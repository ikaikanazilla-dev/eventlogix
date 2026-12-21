<?php

namespace App\Http\Controllers\AdminGudang;

use App\Http\Controllers\Controller;
use App\Models\ItemCategory;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(
        private readonly ActivityLogger $activityLogger,
    ) {}

    public function index(): View
    {
        $categories = ItemCategory::withCount('items')->orderBy('name')->paginate(15);

        return view('admin-gudang.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin-gudang.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:item_categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $category = ItemCategory::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        $this->activityLogger->log($request->user(), 'category_created', 'inventory', "Kategori {$category->name} dibuat.", $category);

        return redirect()->route('admin-gudang.categories.index')->with('success', "Kategori {$category->name} berhasil ditambahkan.");
    }

    public function edit(ItemCategory $category): View
    {
        return view('admin-gudang.categories.edit', compact('category'));
    }

    public function update(Request $request, ItemCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('item_categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        $this->activityLogger->log($request->user(), 'category_updated', 'inventory', "Kategori {$category->name} diperbarui.", $category);

        return redirect()->route('admin-gudang.categories.index')->with('success', "Kategori {$category->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, ItemCategory $category): RedirectResponse
    {
        if ($category->items()->withTrashed()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki data barang terkait.');
        }

        $name = $category->name;
        $category->delete();

        $this->activityLogger->log($request->user(), 'category_deleted', 'inventory', "Kategori {$name} dihapus.");

        return redirect()->route('admin-gudang.categories.index')->with('success', "Kategori {$name} berhasil dihapus.");
    }
}
