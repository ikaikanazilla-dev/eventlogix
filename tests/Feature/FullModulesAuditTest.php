<?php

namespace Tests\Feature;

use App\Enums\EventStatus;
use App\Enums\ItemCondition;
use App\Enums\RequestStatus;
use App\Enums\UserRole;
use App\Http\Controllers\ReportController;
use App\Models\Distribution;
use App\Models\Event;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\LogisticRequest;
use App\Models\RequestDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FullModulesAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_user_and_category_crud_and_toggle_active(): void
    {
        $admin = User::factory()->create(['role' => UserRole::AdminGudang]);

        // Category CRUD
        $this->actingAs($admin)->post(route('admin-gudang.categories.store'), [
            'name' => 'Stage Lighting',
            'description' => 'Lighting gear',
        ])->assertRedirect(route('admin-gudang.categories.index'));

        $cat = ItemCategory::where('name', 'Stage Lighting')->firstOrFail();

        $this->actingAs($admin)->put(route('admin-gudang.categories.update', $cat), [
            'name' => 'Stage Lighting Pro',
            'description' => 'Updated',
        ])->assertRedirect(route('admin-gudang.categories.index'));

        $this->assertSame('Stage Lighting Pro', $cat->fresh()->name);

        // User CRUD + Toggle Active
        $this->actingAs($admin)->post(route('admin-gudang.users.store'), [
            'name' => 'New Officer',
            'email' => 'newofficer@eventlogix.com',
            'role' => UserRole::PetugasLapangan->value,
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'is_active' => '1',
        ])->assertRedirect(route('admin-gudang.users.index'));

        $officer = User::where('email', 'newofficer@eventlogix.com')->firstOrFail();
        $this->assertTrue($officer->is_active);

        $this->actingAs($admin)->patch(route('admin-gudang.users.toggle-active', $officer))->assertRedirect();
        $this->assertFalse($officer->fresh()->is_active);
    }

    public function test_duplicate_distribution_is_prevented_and_field_officer_borrowing_is_scoped(): void
    {
        $admin = User::factory()->create(['role' => UserRole::AdminGudang]);
        $coord = User::factory()->create(['role' => UserRole::KoordinatorEvent]);
        $officerA = User::factory()->create(['role' => UserRole::PetugasLapangan]);
        $officerB = User::factory()->create(['role' => UserRole::PetugasLapangan]);

        $cat = ItemCategory::create(['name' => 'Audio', 'slug' => 'audio']);
        $item = Item::create([
            'category_id' => $cat->id,
            'code' => 'BRG-5001',
            'name' => 'Mixer',
            'total_stock' => 10,
            'available_stock' => 10,
            'borrowed_stock' => 0,
            'damaged_stock' => 0,
            'min_stock_threshold' => 2,
            'condition' => ItemCondition::Baik,
        ]);

        $event = Event::create([
            'coordinator_id' => $coord->id,
            'code' => 'EVT-5001',
            'name' => 'Festival',
            'organizer' => 'Org',
            'location' => 'Jakarta',
            'start_date' => now()->addDays(3),
            'end_date' => now()->addDays(4),
            'status' => EventStatus::Planned,
        ]);

        $req = LogisticRequest::create([
            'request_number' => 'REQ-5001',
            'event_id' => $event->id,
            'coordinator_id' => $coord->id,
            'requested_date' => now(),
            'delivery_date' => now()->addDays(2),
            'destination' => 'Jakarta',
            'status' => RequestStatus::Submitted,
        ]);
        RequestDetail::create(['logistic_request_id' => $req->id, 'item_id' => $item->id, 'requested_qty' => 2]);
        $this->actingAs($admin)->post(route('logistics.approve', $req));

        // First distribution succeeds
        $this->actingAs($admin)->post(route('distributions.store'), [
            'logistic_request_id' => $req->id,
            'field_officer_id' => $officerA->id,
            'delivery_date' => now()->addDays(2)->format('Y-m-d'),
            'destination' => 'Jakarta',
        ])->assertRedirect();

        // Duplicate distribution for same request fails
        $this->actingAs($admin)->post(route('distributions.store'), [
            'logistic_request_id' => $req->id,
            'field_officer_id' => $officerA->id,
            'delivery_date' => now()->addDays(2)->format('Y-m-d'),
            'destination' => 'Jakarta',
        ])->assertSessionHas('error');

        $this->assertSame(1, Distribution::where('logistic_request_id', $req->id)->count());

        // Officer B cannot view or return borrowing assigned to Officer A
        $borrowing = $req->fresh()->borrowing;
        $this->actingAs($officerB)->get(route('borrowings.show', $borrowing))->assertForbidden();
        $this->actingAs($officerA)->get(route('borrowings.show', $borrowing))->assertOk();
    }

    public function test_condition_logging_notifications_activity_logs_and_all_8_reports(): void
    {
        $admin = User::factory()->create(['role' => UserRole::AdminGudang]);
        $manager = User::factory()->create(['role' => UserRole::Manajer]);
        $cat = ItemCategory::create(['name' => 'Power', 'slug' => 'power']);
        $item = Item::create([
            'category_id' => $cat->id,
            'code' => 'BRG-6001',
            'name' => 'Power Distro',
            'total_stock' => 10,
            'available_stock' => 10,
            'borrowed_stock' => 0,
            'damaged_stock' => 0,
            'min_stock_threshold' => 2,
            'condition' => ItemCondition::Baik,
        ]);

        // Log condition damage -> deducts from available_stock, moves to damaged_stock
        $this->actingAs($admin)->post(route('conditions.store'), [
            'item_id' => $item->id,
            'current_condition' => ItemCondition::RusakRingan->value,
            'quantity_affected' => 2,
            'inspection_date' => now()->format('Y-m-d'),
            'description' => 'MCB rusak pada 2 unit',
        ])->assertRedirect(route('conditions.index'));

        $item->refresh();
        $this->assertSame(8, $item->available_stock);
        $this->assertSame(2, $item->damaged_stock);

        // Manager receives notification & can view notifications and activity logs
        $this->actingAs($manager)->get(route('notifications.index'))->assertOk();
        $this->actingAs($manager)->post(route('notifications.read-all'))->assertRedirect();
        $this->actingAs($manager)->get(route('activity-logs.index'))->assertOk();

        // All 8 report types render cleanly
        foreach (array_keys(ReportController::REPORT_TYPES) as $type) {
            $this->actingAs($manager)->get(route('reports.index', ['type' => $type]))->assertOk();
        }
    }

    public function test_profile_update_and_password_change(): void
    {
        $user = User::factory()->create(['role' => UserRole::KoordinatorEvent]);

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Updated Coordinator',
            'email' => $user->email,
            'phone' => '08123456789',
        ])->assertRedirect();

        $this->assertSame('Updated Coordinator', $user->fresh()->name);

        $this->actingAs($user)->put(route('profile.password'), [
            'current_password' => 'password',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertRedirect();
    }

    public function test_validation_and_role_mutation_boundaries_are_enforced(): void
    {
        $admin = User::factory()->create(['role' => UserRole::AdminGudang]);
        $coord = User::factory()->create(['role' => UserRole::KoordinatorEvent]);
        $officer = User::factory()->create(['role' => UserRole::PetugasLapangan]);
        $manager = User::factory()->create(['role' => UserRole::Manajer]);

        $cat = ItemCategory::create(['name' => 'Rigging', 'slug' => 'rigging']);
        $item = Item::create([
            'category_id' => $cat->id,
            'code' => 'BRG-7001',
            'name' => 'Truss',
            'total_stock' => 4,
            'available_stock' => 4,
            'borrowed_stock' => 0,
            'damaged_stock' => 0,
            'min_stock_threshold' => 1,
            'condition' => ItemCondition::Baik,
        ]);

        // Manager cannot mutate inventory, categories, users, or events
        $this->actingAs($manager)->post(route('inventory.store'), ['name' => 'X'])->assertForbidden();
        $this->actingAs($manager)->get(route('admin-gudang.users.index'))->assertForbidden();
        $this->actingAs($manager)->get(route('admin-gudang.categories.index'))->assertForbidden();
        $this->actingAs($manager)->post(route('events.store'), ['name' => 'Y'])->assertForbidden();

        // Admin cannot assign non-coordinator as event coordinator
        $this->actingAs($admin)->post(route('events.store'), [
            'name' => 'Invalid Coord Event',
            'organizer' => 'Org',
            'location' => 'Jakarta',
            'start_date' => now()->addDays(2)->format('Y-m-d'),
            'end_date' => now()->addDays(3)->format('Y-m-d'),
            'status' => EventStatus::Planned->value,
            'coordinator_id' => $officer->id,
        ])->assertSessionHasErrors('coordinator_id');

        // Condition quantity_affected cannot exceed total_stock
        $this->actingAs($admin)->post(route('conditions.store'), [
            'item_id' => $item->id,
            'current_condition' => ItemCondition::RusakRingan->value,
            'quantity_affected' => 10,
            'inspection_date' => now()->format('Y-m-d'),
            'description' => 'Melebihi stok',
        ])->assertSessionHasErrors('quantity_affected');

        // Cancelled event cannot receive new logistics request
        $cancelledEvent = Event::create([
            'coordinator_id' => $coord->id,
            'code' => 'EVT-CANCEL-1',
            'name' => 'Cancelled Event',
            'organizer' => 'Org',
            'location' => 'Jakarta',
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(6),
            'status' => EventStatus::Cancelled,
        ]);

        $this->actingAs($coord)->post(route('logistics.store'), [
            'event_id' => $cancelledEvent->id,
            'delivery_date' => now()->addDays(4)->format('Y-m-d'),
            'destination' => 'Jakarta',
            'items' => [['item_id' => $item->id, 'requested_qty' => 1]],
        ])->assertSessionHas('error');
    }
}
