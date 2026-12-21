<?php

namespace App\Http\Controllers;

use App\Enums\ItemCondition;
use App\Enums\StockMovementType;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Services\ActivityLogger;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;

class InventoryController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventoryService,
        private readonly ActivityLogger $activityLogger,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Item::class);

        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category_id');
        $condition = $request->query('condition');
        $sort = $request->query('sort', 'name');
        $direction = $request->query('direction', 'asc') === 'desc' ? 'desc' : 'asc';

        $allowedSorts = ['code', 'name', 'total_stock', 'available_stock', 'created_at'];
        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'name';
        }

        $items = Item::query()
            ->with('category')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('storage_location', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($condition, fn ($q) => $q->where('condition', $condition))
            ->orderBy($sort, $direction)
            ->paginate(12)
            ->withQueryString();

        $categories = ItemCategory::orderBy('name')->get();
        $conditions = ItemCondition::cases();

        return view('inventory.index', compact('items', 'categories', 'conditions', 'search', 'categoryId', 'condition', 'sort', 'direction'));
    }

    public function create(): View
    {
        Gate::authorize('create', Item::class);

        $categories = ItemCategory::orderBy('name')->get();
        $conditions = ItemCondition::cases();
        $suggestedCode = $this->inventoryService->generateUniqueCode();

        return view('inventory.create', compact('categories', 'conditions', 'suggestedCode'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Item::class);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:item_categories,id'],
            'code' => ['nullable', 'string', 'max:40', 'unique:items,code'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'initial_stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'min_stock_threshold' => ['required', 'integer', 'min:0', 'max:10000'],
            'storage_location' => ['nullable', 'string', 'max:255'],
            'condition' => ['required', Rule::enum(ItemCondition::class)],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            if (@getimagesize($file->getRealPath()) === false) {
                return back()->withInput()->withErrors(['image' => 'File gambar tidak valid.']);
            }
            $imagePath = $file->store('items', 'public');
        }

        $item = DB::transaction(function () use ($validated, $imagePath, $request) {
            $code = ! empty($validated['code']) ? strtoupper(trim($validated['code'])) : $this->inventoryService->generateUniqueCode();
            $initialStock = (int) $validated['initial_stock'];

            $item = Item::create([
                'category_id' => $validated['category_id'],
                'code' => $code,
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'total_stock' => 0,
                'available_stock' => 0,
                'borrowed_stock' => 0,
                'damaged_stock' => 0,
                'min_stock_threshold' => $validated['min_stock_threshold'],
                'storage_location' => $validated['storage_location'] ?? null,
                'condition' => $validated['condition'],
                'image_path' => $imagePath,
            ]);

            if ($initialStock > 0) {
                $this->inventoryService->adjustStock(
                    $item,
                    $request->user(),
                    StockMovementType::Initial,
                    $initialStock,
                    'Initial stock on item creation',
                    Item::class,
                    $item->id,
                    $item->code
                );
            }

            $this->activityLogger->log(
                $request->user(),
                'item_created',
                'inventory',
                "Barang baru {$item->name} ({$item->code}) ditambahkan.",
                $item,
                $item->code
            );

            return $item;
        });

        return redirect()->route('inventory.show', $item)->with('success', "Barang {$item->name} berhasil ditambahkan.");
    }

    public function show(Item $inventory): View
    {
        Gate::authorize('view', $inventory);

        $item = $inventory->load('category');
        $movements = $item->stockMovements()->with('user')->latest()->paginate(10, ['*'], 'movements_page');
        $conditionLogs = $item->conditionLogs()->with(['reporter', 'event'])->latest('inspection_date')->paginate(10, ['*'], 'conditions_page');

        return view('inventory.show', compact('item', 'movements', 'conditionLogs'));
    }

    public function edit(Item $inventory): View
    {
        Gate::authorize('update', $inventory);

        $item = $inventory;
        $categories = ItemCategory::orderBy('name')->get();
        $conditions = ItemCondition::cases();

        return view('inventory.edit', compact('item', 'categories', 'conditions'));
    }

    public function update(Request $request, Item $inventory): RedirectResponse
    {
        Gate::authorize('update', $inventory);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:item_categories,id'],
            'code' => ['required', 'string', 'max:40', Rule::unique('items', 'code')->ignore($inventory->id)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'min_stock_threshold' => ['required', 'integer', 'min:0', 'max:10000'],
            'storage_location' => ['nullable', 'string', 'max:255'],
            'condition' => ['required', Rule::enum(ItemCondition::class)],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            if (@getimagesize($file->getRealPath()) === false) {
                return back()->withInput()->withErrors(['image' => 'File gambar tidak valid.']);
            }
            if ($inventory->image_path) {
                Storage::disk('public')->delete($inventory->image_path);
            }
            $validated['image_path'] = $file->store('items', 'public');
        }

        unset($validated['image']);
        $validated['code'] = strtoupper(trim($validated['code']));
        $inventory->update($validated);

        $this->activityLogger->log(
            $request->user(),
            'item_updated',
            'inventory',
            "Barang {$inventory->name} ({$inventory->code}) diperbarui.",
            $inventory,
            $inventory->code
        );

        return redirect()->route('inventory.show', $inventory)->with('success', "Barang {$inventory->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, Item $inventory): RedirectResponse
    {
        Gate::authorize('delete', $inventory);

        if ($inventory->borrowed_stock > 0) {
            return back()->with('error', 'Barang tidak dapat dihapus karena masih ada unit yang sedang dipinjam.');
        }

        $inventory->delete();

        $this->activityLogger->log(
            $request->user(),
            'item_deleted',
            'inventory',
            "Barang {$inventory->name} ({$inventory->code}) diarsipkan/dihapus.",
            $inventory,
            $inventory->code
        );

        return redirect()->route('inventory.index')->with('success', "Barang {$inventory->name} berhasil dihapus.");
    }

    public function adjustStock(Request $request, Item $item): RedirectResponse
    {
        Gate::authorize('adjustStock', $item);

        $validated = $request->validate([
            'type' => ['required', Rule::in([
                StockMovementType::Addition->value,
                StockMovementType::AdjustmentIn->value,
                StockMovementType::AdjustmentOut->value,
                StockMovementType::DamageDeduction->value,
                StockMovementType::RepairRestore->value,
            ])],
            'quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'reason' => ['required', 'string', 'min:3', 'max:255'],
        ]);

        try {
            $this->inventoryService->adjustStock(
                $item,
                $request->user(),
                StockMovementType::from($validated['type']),
                (int) $validated['quantity'],
                $validated['reason']
            );
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Stok {$item->name} berhasil diperbarui.");
    }
}
