<?php

namespace Tests\Feature;

use App\Enums\BorrowingStatus;
use App\Enums\EventStatus;
use App\Enums\ItemCondition;
use App\Enums\RequestStatus;
use App\Enums\UserRole;
use App\Models\Event;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\LogisticRequest;
use App\Models\RequestDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogisticsBorrowingReturnTest extends TestCase
{
    use RefreshDatabase;

    private function seedScenario(): array
    {
        $admin = User::factory()->create(['role' => UserRole::AdminGudang]);
        $coord = User::factory()->create(['role' => UserRole::KoordinatorEvent]);
        $cat = ItemCategory::create(['name' => 'Audio', 'slug' => 'audio']);
        $item = Item::create([
            'category_id' => $cat->id,
            'code' => 'BRG-1001',
            'name' => 'Speaker 15"',
            'total_stock' => 10,
            'available_stock' => 10,
            'borrowed_stock' => 0,
            'damaged_stock' => 0,
            'min_stock_threshold' => 2,
            'condition' => ItemCondition::Baik,
        ]);
        $event = Event::create([
            'coordinator_id' => $coord->id,
            'code' => 'EVT-1001',
            'name' => 'Tech Expo',
            'organizer' => 'TechCorp',
            'location' => 'JCC',
            'start_date' => now()->addDays(3),
            'end_date' => now()->addDays(4),
            'status' => EventStatus::Planned,
        ]);

        return compact('admin', 'coord', 'item', 'event');
    }

    public function test_two_requests_cannot_allocate_beyond_available_stock_and_no_double_approval(): void
    {
        ['admin' => $admin, 'coord' => $coord, 'item' => $item, 'event' => $event] = $this->seedScenario();

        $req1 = LogisticRequest::create([
            'request_number' => 'REQ-1001',
            'event_id' => $event->id,
            'coordinator_id' => $coord->id,
            'requested_date' => now(),
            'delivery_date' => now()->addDays(2),
            'destination' => 'JCC',
            'status' => RequestStatus::Submitted,
        ]);
        RequestDetail::create(['logistic_request_id' => $req1->id, 'item_id' => $item->id, 'requested_qty' => 7]);

        $req2 = LogisticRequest::create([
            'request_number' => 'REQ-1002',
            'event_id' => $event->id,
            'coordinator_id' => $coord->id,
            'requested_date' => now(),
            'delivery_date' => now()->addDays(2),
            'destination' => 'JCC',
            'status' => RequestStatus::Submitted,
        ]);
        RequestDetail::create(['logistic_request_id' => $req2->id, 'item_id' => $item->id, 'requested_qty' => 5]);

        // Approve req1 (7 of 10)
        $this->actingAs($admin)->post(route('logistics.approve', $req1))->assertRedirect();
        $this->assertSame(RequestStatus::Approved, $req1->fresh()->status);
        $this->assertSame(3, $item->fresh()->available_stock);
        $this->assertSame(7, $item->fresh()->borrowed_stock);

        // Duplicate approval of req1 fails
        $this->actingAs($admin)->post(route('logistics.approve', $req1))->assertSessionHas('error');

        // Approving req2 (5 > 3 available) fails
        $this->actingAs($admin)->post(route('logistics.approve', $req2))->assertSessionHas('error');
        $this->assertSame(RequestStatus::Submitted, $req2->fresh()->status);
        $this->assertSame(3, $item->fresh()->available_stock);
    }

    public function test_partial_returns_and_damaged_items_do_not_return_to_available_stock(): void
    {
        ['admin' => $admin, 'coord' => $coord, 'item' => $item, 'event' => $event] = $this->seedScenario();

        $req = LogisticRequest::create([
            'request_number' => 'REQ-2001',
            'event_id' => $event->id,
            'coordinator_id' => $coord->id,
            'requested_date' => now(),
            'delivery_date' => now()->addDays(2),
            'destination' => 'JCC',
            'status' => RequestStatus::Submitted,
        ]);
        RequestDetail::create(['logistic_request_id' => $req->id, 'item_id' => $item->id, 'requested_qty' => 6]);

        $this->actingAs($admin)->post(route('logistics.approve', $req));
        $borrowing = $req->fresh()->borrowing;
        $detail = $borrowing->details->first();

        // Partial return: 3 good
        $this->actingAs($admin)->post(route('borrowings.return', $borrowing), [
            'items' => [
                ['borrowing_detail_id' => $detail->id, 'returned_qty' => 3, 'condition' => ItemCondition::Baik->value],
            ],
        ])->assertRedirect();

        $this->assertSame(BorrowingStatus::PartialReturned, $borrowing->fresh()->status);
        $this->assertSame(7, $item->fresh()->available_stock);
        $this->assertSame(3, $item->fresh()->borrowed_stock);

        // Remaining 3 returned damaged (rusak_berat) -> MUST NOT enter available_stock
        $this->actingAs($admin)->post(route('borrowings.return', $borrowing), [
            'items' => [
                ['borrowing_detail_id' => $detail->id, 'returned_qty' => 3, 'condition' => ItemCondition::RusakBerat->value, 'notes' => 'Cone sobek'],
            ],
        ])->assertRedirect();

        $this->assertSame(BorrowingStatus::Returned, $borrowing->fresh()->status);
        $this->assertSame(7, $item->fresh()->available_stock);
        $this->assertSame(0, $item->fresh()->borrowed_stock);
        $this->assertSame(3, $item->fresh()->damaged_stock);

        $this->assertDatabaseHas('condition_logs', [
            'item_id' => $item->id,
            'current_condition' => ItemCondition::RusakBerat->value,
            'quantity_affected' => 3,
        ]);
    }
}
