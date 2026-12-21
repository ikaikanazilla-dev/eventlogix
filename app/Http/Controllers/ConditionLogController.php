<?php

namespace App\Http\Controllers;

use App\Enums\ItemCondition;
use App\Models\ConditionLog;
use App\Models\Event;
use App\Models\Item;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;

class ConditionLogController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventoryService,
    ) {}

    public function index(Request $request): View
    {
        $itemId = $request->query('item_id');
        $condition = $request->query('condition');

        $logs = ConditionLog::query()
            ->with(['item', 'event', 'reporter'])
            ->when($itemId, fn ($q) => $q->where('item_id', $itemId))
            ->when($condition, fn ($q) => $q->where('current_condition', $condition))
            ->latest('inspection_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $items = Item::orderBy('name')->get();
        $events = Event::orderByDesc('start_date')->get();
        $conditions = ItemCondition::cases();

        return view('conditions.index', compact('logs', 'items', 'events', 'conditions', 'itemId', 'condition'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'event_id' => ['nullable', 'exists:events,id'],
            'current_condition' => ['required', Rule::enum(ItemCondition::class)],
            'quantity_affected' => ['required', 'integer', 'min:1', 'max:1000'],
            'inspection_date' => ['required', 'date'],
            'description' => ['required', 'string', 'min:5', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            if (@getimagesize($file->getRealPath()) === false) {
                return back()->withInput()->withErrors(['photo' => 'File foto tidak valid.']);
            }
            $photoPath = $file->store('conditions', 'public');
        }

        $item = Item::findOrFail($validated['item_id']);

        if ((int) $validated['quantity_affected'] > $item->total_stock) {
            return back()->withInput()->withErrors([
                'quantity_affected' => "Jumlah unit terdampak ({$validated['quantity_affected']}) tidak boleh melebihi total stok barang ({$item->total_stock}).",
            ]);
        }

        try {
            $this->inventoryService->recordCondition(
                $item,
                $request->user(),
                ItemCondition::from($validated['current_condition']),
                (int) $validated['quantity_affected'],
                $validated['inspection_date'],
                $validated['description'],
                $validated['event_id'] ?? null,
                $photoPath
            );
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('conditions.index')->with('success', "Catatan kondisi untuk {$item->name} berhasil disimpan.");
    }
}
