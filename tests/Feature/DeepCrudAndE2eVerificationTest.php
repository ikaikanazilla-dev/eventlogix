<?php

namespace Tests\Feature;

use App\Enums\BorrowingStatus;
use App\Enums\DistributionStatus;
use App\Enums\EventStatus;
use App\Enums\ItemCondition;
use App\Enums\RequestStatus;
use App\Enums\StockMovementType;
use App\Enums\UserRole;
use App\Models\Borrowing;
use App\Models\Distribution;
use App\Models\Event;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\LogisticRequest;
use App\Models\User;
use App\Notifications\EventLogixNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DeepCrudAndE2eVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_full_crud_and_self_deactivation_guard(): void
    {
        $admin = User::factory()->create(['role' => UserRole::AdminGudang]);

        // Create
        $this->actingAs($admin)->post(route('admin-gudang.users.store'), [
            'name' => 'Petugas Satu',
            'email' => 'petugas1@eventlogix.com',
            'role' => UserRole::PetugasLapangan->value,
            'phone' => '0811111111',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
            'is_active' => '1',
        ])->assertRedirect(route('admin-gudang.users.index'));

        $user = User::where('email', 'petugas1@eventlogix.com')->firstOrFail();

        // Read
        $this->actingAs($admin)->get(route('admin-gudang.users.index', ['search' => 'Petugas Satu']))
            ->assertOk()
            ->assertSee('petugas1@eventlogix.com');
        $this->actingAs($admin)->get(route('admin-gudang.users.edit', $user))
            ->assertOk()
            ->assertSee('Petugas Satu');

        // Update
        $this->actingAs($admin)->put(route('admin-gudang.users.update', $user), [
            'name' => 'Petugas Satu Updated',
            'email' => 'petugas1@eventlogix.com',
            'role' => UserRole::KoordinatorEvent->value,
            'phone' => '0822222222',
        ])->assertRedirect(route('admin-gudang.users.index'));

        $user->refresh();
        $this->assertSame('Petugas Satu Updated', $user->name);
        $this->assertSame(UserRole::KoordinatorEvent, $user->role);

        // Toggle active & self-deactivation guard
        $this->actingAs($admin)->patch(route('admin-gudang.users.toggle-active', $user))->assertRedirect();
        $this->assertFalse($user->fresh()->is_active);

        $this->actingAs($admin)->patch(route('admin-gudang.users.toggle-active', $admin))
            ->assertSessionHas('error');
        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_categories_and_inventory_full_crud_with_relations_guard(): void
    {
        $admin = User::factory()->create(['role' => UserRole::AdminGudang]);

        // Category Create -> Read -> Update -> Delete (when empty)
        $this->actingAs($admin)->post(route('admin-gudang.categories.store'), [
            'name' => 'Dekorasi Panggung',
            'description' => 'Backdrop dan properti',
        ])->assertRedirect(route('admin-gudang.categories.index'));

        $cat = ItemCategory::where('name', 'Dekorasi Panggung')->firstOrFail();
        $this->actingAs($admin)->get(route('admin-gudang.categories.edit', $cat))->assertOk()->assertSee('Dekorasi Panggung');
        $this->actingAs($admin)->put(route('admin-gudang.categories.update', $cat), [
            'name' => 'Dekorasi Event',
            'description' => 'Properti panggung',
        ])->assertRedirect(route('admin-gudang.categories.index'));
        $this->assertSame('Dekorasi Event', $cat->fresh()->name);

        // Delete empty category succeeds
        $this->actingAs($admin)->delete(route('admin-gudang.categories.destroy', $cat))
            ->assertRedirect(route('admin-gudang.categories.index'));
        $this->assertDatabaseMissing('item_categories', ['id' => $cat->id]);

        // Inventory Create -> Read -> Update -> Stock Addition -> Delete
        $cat2 = ItemCategory::create(['name' => 'Audio', 'slug' => 'audio']);
        $this->actingAs($admin)->post(route('inventory.store'), [
            'category_id' => $cat2->id,
            'code' => 'BRG-8801',
            'name' => 'Mixer Digital',
            'initial_stock' => 5,
            'min_stock_threshold' => 1,
            'storage_location' => 'Rak X-1',
            'condition' => ItemCondition::Baik->value,
        ])->assertRedirect();

        $item = Item::where('code', 'BRG-8801')->firstOrFail();
        $this->actingAs($admin)->get(route('inventory.index', ['search' => 'BRG-8801']))->assertOk()->assertSee('Mixer Digital');
        $this->actingAs($admin)->get(route('inventory.show', $item))->assertOk()->assertSee('Rak X-1');

        // Update
        $this->actingAs($admin)->put(route('inventory.update', $item), [
            'category_id' => $cat2->id,
            'code' => 'BRG-8801',
            'name' => 'Mixer Digital Pro',
            'min_stock_threshold' => 2,
            'storage_location' => 'Rak X-2',
            'condition' => ItemCondition::Baik->value,
        ])->assertRedirect(route('inventory.show', $item));
        $this->assertSame('Mixer Digital Pro', $item->fresh()->name);

        // Stock Addition
        $this->actingAs($admin)->post(route('inventory.adjust-stock', $item), [
            'type' => StockMovementType::Addition->value,
            'quantity' => 3,
            'reason' => 'Pembelian unit baru',
        ])->assertRedirect();
        $this->assertSame(8, $item->fresh()->total_stock);
        $this->assertSame(8, $item->fresh()->available_stock);

        // Cannot delete if borrowed_stock > 0
        $item->update(['borrowed_stock' => 1, 'available_stock' => 7]);
        $this->actingAs($admin)->delete(route('inventory.destroy', $item))->assertSessionHas('error');
        $this->assertNull($item->fresh()->deleted_at);

        // Can soft-delete when borrowed_stock == 0
        $item->update(['borrowed_stock' => 0, 'available_stock' => 8]);
        $this->actingAs($admin)->delete(route('inventory.destroy', $item))->assertRedirect(route('inventory.index'));
        $this->assertSoftDeleted('items', ['id' => $item->id]);
    }

    public function test_events_and_logistics_requests_full_crud_and_workflow(): void
    {
        $admin = User::factory()->create(['role' => UserRole::AdminGudang]);
        $coord = User::factory()->create(['role' => UserRole::KoordinatorEvent]);
        $cat = ItemCategory::create(['name' => 'Lighting', 'slug' => 'lighting']);
        $item = Item::create([
            'category_id' => $cat->id,
            'code' => 'BRG-8802',
            'name' => 'Beam 230W',
            'total_stock' => 10,
            'available_stock' => 10,
            'borrowed_stock' => 0,
            'damaged_stock' => 0,
            'min_stock_threshold' => 2,
            'condition' => ItemCondition::Baik,
        ]);

        // Event Create -> Read -> Update -> Delete (when no requests)
        $this->actingAs($coord)->post(route('events.store'), [
            'code' => 'EVT-8801',
            'name' => 'Konser Malam',
            'organizer' => 'PT Musik',
            'location' => 'Jakarta',
            'start_date' => now()->addDays(5)->format('Y-m-d'),
            'end_date' => now()->addDays(6)->format('Y-m-d'),
            'status' => EventStatus::Planned->value,
        ])->assertRedirect();

        $event = Event::where('code', 'EVT-8801')->firstOrFail();
        $this->actingAs($coord)->get(route('events.show', $event))->assertOk()->assertSee('Konser Malam');
        $this->actingAs($coord)->put(route('events.update', $event), [
            'code' => 'EVT-8801',
            'name' => 'Konser Malam Raya',
            'organizer' => 'PT Musik',
            'location' => 'Bandung',
            'start_date' => now()->addDays(5)->format('Y-m-d'),
            'end_date' => now()->addDays(7)->format('Y-m-d'),
            'status' => EventStatus::InPreparation->value,
        ])->assertRedirect(route('events.show', $event));
        $this->assertSame('Konser Malam Raya', $event->fresh()->name);

        // Logistics Request Create (Draft) -> Read -> Update (Draft) -> Submit -> Stock Check -> Reject
        $this->actingAs($coord)->post(route('logistics.store'), [
            'event_id' => $event->id,
            'delivery_date' => now()->addDays(4)->format('Y-m-d'),
            'destination' => 'Loading Dock A',
            'action' => 'draft',
            'items' => [
                ['item_id' => $item->id, 'requested_qty' => 2],
            ],
        ])->assertRedirect();

        $req = LogisticRequest::where('event_id', $event->id)->firstOrFail();
        $this->assertSame(RequestStatus::Draft, $req->status);

        // Event with linked request cannot be deleted
        $this->actingAs($coord)->delete(route('events.destroy', $event))->assertSessionHas('error');

        // Update Draft
        $this->actingAs($coord)->put(route('logistics.update', $req), [
            'event_id' => $event->id,
            'delivery_date' => now()->addDays(4)->format('Y-m-d'),
            'destination' => 'Loading Dock B',
            'items' => [
                ['item_id' => $item->id, 'requested_qty' => 4],
            ],
        ])->assertRedirect(route('logistics.show', $req));
        $this->assertSame('Loading Dock B', $req->fresh()->destination);
        $this->assertSame(4, $req->details()->first()->requested_qty);

        // Submit -> cannot edit non-draft -> Stock Check -> Reject
        $this->actingAs($coord)->post(route('logistics.submit', $req))->assertRedirect();
        $this->assertSame(RequestStatus::Submitted, $req->fresh()->status);

        // Duplicate submit blocked
        $this->actingAs($coord)->post(route('logistics.submit', $req))->assertForbidden();
        // Edit non-draft blocked
        $this->actingAs($coord)->get(route('logistics.edit', $req))->assertForbidden();

        // Admin marks stock check then rejects
        $this->actingAs($admin)->post(route('logistics.stock-check', $req))->assertRedirect();
        $this->assertSame(RequestStatus::StockCheck, $req->fresh()->status);

        $this->actingAs($admin)->post(route('logistics.reject', $req), [
            'rejection_reason' => 'Jadwal bentrok dengan event utama.',
        ])->assertRedirect();
        $this->assertSame(RequestStatus::Rejected, $req->fresh()->status);
        $this->assertSame(10, $item->fresh()->available_stock);
    }

    public function test_over_return_double_return_notifications_and_profile_password_guards(): void
    {
        $admin = User::factory()->create(['role' => UserRole::AdminGudang]);
        $coord = User::factory()->create(['role' => UserRole::KoordinatorEvent]);
        $cat = ItemCategory::create(['name' => 'Power', 'slug' => 'power']);
        $item = Item::create([
            'category_id' => $cat->id,
            'code' => 'BRG-8803',
            'name' => 'Genset 20KVA',
            'total_stock' => 5,
            'available_stock' => 5,
            'borrowed_stock' => 0,
            'damaged_stock' => 0,
            'min_stock_threshold' => 1,
            'condition' => ItemCondition::Baik,
        ]);
        $event = Event::create([
            'coordinator_id' => $coord->id,
            'code' => 'EVT-8802',
            'name' => 'Expo',
            'organizer' => 'Org',
            'location' => 'Surabaya',
            'start_date' => now()->addDays(2),
            'end_date' => now()->addDays(3),
            'status' => EventStatus::Planned,
        ]);
        $req = LogisticRequest::create([
            'request_number' => 'REQ-8801',
            'event_id' => $event->id,
            'coordinator_id' => $coord->id,
            'requested_date' => now(),
            'delivery_date' => now()->addDay(),
            'destination' => 'Surabaya',
            'status' => RequestStatus::Submitted,
        ]);
        $req->details()->create(['item_id' => $item->id, 'requested_qty' => 2]);
        $this->actingAs($admin)->post(route('logistics.approve', $req));

        $borrowing = $req->fresh()->borrowing;
        $detail = $borrowing->details()->first();

        // Over-return (3 > 2) must fail cleanly without partial changes
        $this->actingAs($admin)->post(route('borrowings.return', $borrowing), [
            'items' => [
                ['borrowing_detail_id' => $detail->id, 'returned_qty' => 3, 'condition' => ItemCondition::Baik->value],
            ],
        ])->assertSessionHas('error');
        $this->assertSame(3, $item->fresh()->available_stock);

        // Valid full return
        $this->actingAs($admin)->post(route('borrowings.return', $borrowing), [
            'items' => [
                ['borrowing_detail_id' => $detail->id, 'returned_qty' => 2, 'condition' => ItemCondition::Baik->value],
            ],
        ])->assertRedirect();
        $this->assertSame(BorrowingStatus::Returned, $borrowing->fresh()->status);

        // Double return after Returned must fail
        $this->actingAs($admin)->post(route('borrowings.return', $borrowing), [
            'items' => [
                ['borrowing_detail_id' => $detail->id, 'returned_qty' => 1, 'condition' => ItemCondition::Baik->value],
            ],
        ])->assertSessionHas('error');

        // Single notification mark-read
        $admin->notify(new EventLogixNotification('Uji Notif', 'Pesan uji', 'system'));
        $notif = $admin->unreadNotifications()->firstOrFail();
        $this->actingAs($admin)->post(route('notifications.read', $notif->id))->assertRedirect();
        $this->assertNotNull($notif->fresh()->read_at);

        // Profile wrong current_password rejected
        $this->actingAs($coord)->put(route('profile.password'), [
            'current_password' => 'salah-banget',
            'password' => 'baru12345',
            'password_confirmation' => 'baru12345',
        ])->assertSessionHasErrors('current_password');
        $this->assertTrue(Hash::check('password', $coord->fresh()->password));
    }

    public function test_complete_end_to_end_10_step_operational_cycle(): void
    {
        $admin = User::factory()->create(['role' => UserRole::AdminGudang]);
        $coord = User::factory()->create(['role' => UserRole::KoordinatorEvent]);
        $officer = User::factory()->create(['role' => UserRole::PetugasLapangan]);
        $manager = User::factory()->create(['role' => UserRole::Manajer]);
        $cat = ItemCategory::create(['name' => 'Visual', 'slug' => 'visual']);

        // 1. Admin Gudang creates inventory (10 units)
        $this->actingAs($admin)->post(route('inventory.store'), [
            'category_id' => $cat->id,
            'code' => 'BRG-E2E-1',
            'name' => 'LED Panel E2E',
            'initial_stock' => 10,
            'min_stock_threshold' => 2,
            'storage_location' => 'Rak E2E',
            'condition' => ItemCondition::Baik->value,
        ])->assertRedirect();
        $item = Item::where('code', 'BRG-E2E-1')->firstOrFail();

        // 2. Koordinator creates event
        $this->actingAs($coord)->post(route('events.store'), [
            'code' => 'EVT-E2E-1',
            'name' => 'E2E Summit',
            'organizer' => 'EventLogix',
            'location' => 'JCC',
            'start_date' => now()->addDays(3)->format('Y-m-d'),
            'end_date' => now()->addDays(4)->format('Y-m-d'),
            'status' => EventStatus::Planned->value,
        ])->assertRedirect();
        $event = Event::where('code', 'EVT-E2E-1')->firstOrFail();

        // 3. Koordinator submits logistics request for 6 units
        $this->actingAs($coord)->post(route('logistics.store'), [
            'event_id' => $event->id,
            'delivery_date' => now()->addDays(2)->format('Y-m-d'),
            'destination' => 'JCC Hall B',
            'action' => 'submit',
            'items' => [['item_id' => $item->id, 'requested_qty' => 6]],
        ])->assertRedirect();
        $req = LogisticRequest::where('event_id', $event->id)->firstOrFail();

        // 4. Admin Gudang approves request -> available=4, borrowed=6
        $this->actingAs($admin)->post(route('logistics.approve', $req))->assertRedirect();
        $item->refresh();
        $this->assertSame(4, $item->available_stock);
        $this->assertSame(6, $item->borrowed_stock);

        // 5. Admin Gudang creates distribution & marks Ready
        $this->actingAs($admin)->post(route('distributions.store'), [
            'logistic_request_id' => $req->id,
            'field_officer_id' => $officer->id,
            'delivery_date' => now()->addDays(2)->format('Y-m-d'),
            'destination' => 'JCC Hall B',
        ])->assertRedirect();
        $dist = Distribution::where('logistic_request_id', $req->id)->firstOrFail();
        $this->actingAs($admin)->post(route('distributions.status', $dist), ['status' => DistributionStatus::Ready->value]);

        // 6. Petugas Lapangan executes delivery -> PickedUp -> InTransit -> Delivered -> Received
        foreach ([DistributionStatus::PickedUp, DistributionStatus::InTransit, DistributionStatus::Delivered] as $st) {
            $this->actingAs($officer)->post(route('distributions.status', $dist), ['status' => $st->value]);
        }
        $this->actingAs($officer)->post(route('distributions.status', $dist), [
            'status' => DistributionStatus::Received->value,
            'receiver_name' => 'Panitia JCC',
        ]);
        $this->assertSame(DistributionStatus::Received, $dist->fresh()->status);
        $this->assertSame(RequestStatus::Completed, $req->fresh()->status);

        // 7 & 8. Return 4 good + 2 damaged -> available=8, borrowed=0, damaged=2
        $borrowing = Borrowing::where('logistic_request_id', $req->id)->firstOrFail();
        $detail = $borrowing->details()->first();

        $this->actingAs($officer)->post(route('borrowings.return', $borrowing), [
            'distribution_id' => $dist->id,
            'items' => [
                ['borrowing_detail_id' => $detail->id, 'returned_qty' => 4, 'condition' => ItemCondition::Baik->value],
            ],
        ])->assertRedirect();
        $this->actingAs($admin)->post(route('borrowings.return', $borrowing), [
            'distribution_id' => $dist->id,
            'items' => [
                ['borrowing_detail_id' => $detail->id, 'returned_qty' => 2, 'condition' => ItemCondition::RusakRingan->value, 'notes' => 'Frame penyok'],
            ],
        ])->assertRedirect();

        // 9. Verify stock invariants: total = available + borrowed + damaged
        $item->refresh();
        $this->assertSame(10, $item->total_stock);
        $this->assertSame(8, $item->available_stock);
        $this->assertSame(0, $item->borrowed_stock);
        $this->assertSame(2, $item->damaged_stock);
        $this->assertSame($item->total_stock, $item->available_stock + $item->borrowed_stock + $item->damaged_stock);

        // 10. Manajer views dashboard, reports, and exports
        $this->actingAs($manager)->get(route('manajer.dashboard'))->assertOk();
        $this->actingAs($manager)->get(route('reports.index', ['type' => 'inventory']))->assertOk()->assertSee('BRG-E2E-1');
        $this->actingAs($manager)->get(route('reports.export.pdf', ['type' => 'conditions']))->assertOk();
        $this->actingAs($manager)->get(route('reports.export.excel', ['type' => 'stock_movements']))->assertOk();
    }
}
