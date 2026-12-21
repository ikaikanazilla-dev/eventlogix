<?php

namespace Tests\Feature;

use App\Enums\DistributionStatus;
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

class DistributionAndReportingTest extends TestCase
{
    use RefreshDatabase;

    public function test_distribution_lifecycle_surat_jalan_and_completed_immutability(): void
    {
        $admin = User::factory()->create(['role' => UserRole::AdminGudang]);
        $coord = User::factory()->create(['role' => UserRole::KoordinatorEvent]);
        $officer = User::factory()->create(['role' => UserRole::PetugasLapangan]);
        $cat = ItemCategory::create(['name' => 'Visual', 'slug' => 'visual']);
        $item = Item::create([
            'category_id' => $cat->id,
            'code' => 'BRG-3001',
            'name' => 'LED Panel',
            'total_stock' => 20,
            'available_stock' => 20,
            'borrowed_stock' => 0,
            'damaged_stock' => 0,
            'min_stock_threshold' => 2,
            'condition' => ItemCondition::Baik,
        ]);
        $event = Event::create([
            'coordinator_id' => $coord->id,
            'code' => 'EVT-3001',
            'name' => 'Expo 2026',
            'organizer' => 'ExpoID',
            'location' => 'ICE BSD',
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(6),
            'status' => EventStatus::Planned,
        ]);
        $req = LogisticRequest::create([
            'request_number' => 'REQ-3001',
            'event_id' => $event->id,
            'coordinator_id' => $coord->id,
            'requested_date' => now(),
            'delivery_date' => now()->addDays(4),
            'destination' => 'ICE BSD Hall 1',
            'status' => RequestStatus::Submitted,
        ]);
        RequestDetail::create(['logistic_request_id' => $req->id, 'item_id' => $item->id, 'requested_qty' => 5]);
        $this->actingAs($admin)->post(route('logistics.approve', $req));

        // Create distribution
        $this->actingAs($admin)->post(route('distributions.store'), [
            'logistic_request_id' => $req->id,
            'field_officer_id' => $officer->id,
            'delivery_date' => now()->addDays(4)->format('Y-m-d'),
            'destination' => 'ICE BSD Hall 1',
        ])->assertRedirect();

        $dist = $req->distributions()->firstOrFail();

        // Preparing -> Ready -> PickedUp -> Delivered -> Received
        $this->actingAs($admin)->post(route('distributions.status', $dist), ['status' => DistributionStatus::Ready->value]);
        $this->actingAs($officer)->post(route('distributions.status', $dist), ['status' => DistributionStatus::PickedUp->value]);
        $this->actingAs($officer)->post(route('distributions.status', $dist), ['status' => DistributionStatus::Delivered->value]);
        $this->actingAs($officer)->post(route('distributions.status', $dist), [
            'status' => DistributionStatus::Received->value,
            'receiver_name' => 'Bapak Andi Venue',
        ]);

        $this->assertSame(DistributionStatus::Received, $dist->fresh()->status);

        // Completed distribution cannot be arbitrarily reverted
        $this->actingAs($officer)->post(route('distributions.status', $dist), [
            'status' => DistributionStatus::Preparing->value,
        ])->assertSessionHas('error');

        // Surat Jalan HTML & PDF
        $this->actingAs($officer)->get(route('distributions.surat-jalan', $dist))->assertOk()->assertSee('SURAT JALAN');
        $this->actingAs($officer)->get(route('distributions.surat-jalan.pdf', $dist))->assertOk();
    }

    public function test_reports_and_exports_work_for_authorized_roles(): void
    {
        $manager = User::factory()->create(['role' => UserRole::Manajer]);
        $coord = User::factory()->create(['role' => UserRole::KoordinatorEvent]);

        $this->actingAs($coord)->get(route('reports.index'))->assertForbidden();

        $this->actingAs($manager)->get(route('reports.index', ['type' => 'inventory']))->assertOk();
        $this->actingAs($manager)->get(route('reports.export.pdf', ['type' => 'inventory']))->assertOk();
        $this->actingAs($manager)->get(route('reports.export.excel', ['type' => 'inventory']))->assertOk();
    }
}
