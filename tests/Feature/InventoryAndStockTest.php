<?php

namespace Tests\Feature;

use App\Enums\ItemCondition;
use App\Enums\StockMovementType;
use App\Enums\UserRole;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InventoryAndStockTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_item_with_image_and_stock_movement(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => UserRole::AdminGudang]);
        $category = ItemCategory::create(['name' => 'Audio', 'slug' => 'audio']);

        $response = $this->actingAs($admin)->post(route('inventory.store'), [
            'category_id' => $category->id,
            'code' => 'BRG-9001',
            'name' => 'Subwoofer 18 Inch',
            'initial_stock' => 10,
            'min_stock_threshold' => 2,
            'storage_location' => 'Rak Z-1',
            'condition' => ItemCondition::Baik->value,
            'image' => UploadedFile::fake()->createWithContent(
                'subwoofer.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==')
            ),
        ]);

        $response->assertRedirect();
        $item = Item::where('code', 'BRG-9001')->firstOrFail();
        $this->assertSame(10, $item->total_stock);
        $this->assertSame(10, $item->available_stock);
        Storage::disk('public')->assertExists($item->image_path);

        $this->assertDatabaseHas('stock_movements', [
            'item_id' => $item->id,
            'type' => StockMovementType::Initial->value,
            'quantity' => 10,
            'reference_code' => 'BRG-9001',
        ]);
    }

    public function test_stock_cannot_become_negative(): void
    {
        $admin = User::factory()->create(['role' => UserRole::AdminGudang]);
        $category = ItemCategory::create(['name' => 'Lighting', 'slug' => 'lighting']);
        $item = Item::create([
            'category_id' => $category->id,
            'code' => 'BRG-9002',
            'name' => 'LED Par',
            'total_stock' => 5,
            'available_stock' => 5,
            'borrowed_stock' => 0,
            'damaged_stock' => 0,
            'min_stock_threshold' => 1,
            'condition' => ItemCondition::Baik,
        ]);

        $this->actingAs($admin)
            ->post(route('inventory.adjust-stock', $item), [
                'type' => StockMovementType::AdjustmentOut->value,
                'quantity' => 8,
                'reason' => 'Attempt over-deduction',
            ])
            ->assertSessionHas('error');

        $this->assertSame(5, $item->fresh()->available_stock);
    }

    public function test_category_with_items_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => UserRole::AdminGudang]);
        $category = ItemCategory::create(['name' => 'Rigging', 'slug' => 'rigging']);
        Item::create([
            'category_id' => $category->id,
            'code' => 'BRG-9003',
            'name' => 'Truss 2m',
            'total_stock' => 4,
            'available_stock' => 4,
            'borrowed_stock' => 0,
            'damaged_stock' => 0,
            'min_stock_threshold' => 1,
            'condition' => ItemCondition::Baik,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin-gudang.categories.destroy', $category))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('item_categories', ['id' => $category->id]);
    }
}
