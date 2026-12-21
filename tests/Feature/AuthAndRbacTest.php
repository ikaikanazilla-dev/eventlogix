<?php

namespace Tests\Feature;

use App\Enums\EventStatus;
use App\Enums\UserRole;
use App\Models\Distribution;
use App\Models\Event;
use App\Models\LogisticRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_and_login_pages_render(): void
    {
        $this->get('/')->assertOk()->assertSee('EVENTLOGIX')->assertSee('SETIAP');
        $this->get('/login')->assertOk()->assertSee('Selamat Datang');
    }

    public function test_demo_access_is_visible_in_testing_and_hidden_in_production(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('data-testid="demo-access-panel"', false)
            ->assertSee('admin@eventlogix.com');

        $originalEnv = $this->app['env'];
        $this->app['env'] = 'production';

        try {
            $this->get('/login')
                ->assertOk()
                ->assertDontSee('data-testid="demo-access-panel"', false)
                ->assertDontSee('fillDemo(');
        } finally {
            $this->app['env'] = $originalEnv;
        }
    }

    public function test_all_four_roles_redirect_to_respective_dashboards(): void
    {
        $roles = [
            UserRole::AdminGudang->value => '/admin-gudang/dashboard',
            UserRole::KoordinatorEvent->value => '/koordinator-event/dashboard',
            UserRole::PetugasLapangan->value => '/petugas-lapangan/dashboard',
            UserRole::Manajer->value => '/manajer/dashboard',
        ];

        foreach ($roles as $role => $expectedPath) {
            $user = User::factory()->create(['role' => $role, 'is_active' => true]);

            $response = $this->post('/login', [
                'email' => $user->email,
                'password' => 'password',
            ]);

            $response->assertRedirect($expectedPath);
            $this->actingAs($user)->get($expectedPath)->assertOk();
            $this->post('/logout');
        }
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->create(['role' => UserRole::AdminGudang, 'is_active' => false]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_coordinator_cannot_access_other_coordinators_event_or_admin_routes(): void
    {
        $coordA = User::factory()->create(['role' => UserRole::KoordinatorEvent]);
        $coordB = User::factory()->create(['role' => UserRole::KoordinatorEvent]);

        $eventB = Event::create([
            'coordinator_id' => $coordB->id,
            'code' => 'EVT-TEST-001',
            'name' => 'Secret Event',
            'organizer' => 'Org',
            'location' => 'Jakarta',
            'start_date' => now()->addDays(2),
            'end_date' => now()->addDays(3),
            'status' => EventStatus::Planned,
        ]);

        $this->actingAs($coordA)->get(route('events.show', $eventB))->assertForbidden();
        $this->actingAs($coordA)->get(route('events.edit', $eventB))->assertForbidden();
        $this->actingAs($coordA)->get(route('admin-gudang.dashboard'))->assertForbidden();
        $this->actingAs($coordA)->get(route('admin-gudang.users.index'))->assertForbidden();
    }

    public function test_field_officer_cannot_update_unassigned_distribution(): void
    {
        $coord = User::factory()->create(['role' => UserRole::KoordinatorEvent]);
        $officerA = User::factory()->create(['role' => UserRole::PetugasLapangan]);
        $officerB = User::factory()->create(['role' => UserRole::PetugasLapangan]);

        $event = Event::create([
            'coordinator_id' => $coord->id,
            'code' => 'EVT-TEST-002',
            'name' => 'Event Two',
            'organizer' => 'Org',
            'location' => 'Bandung',
            'start_date' => now()->addDays(2),
            'end_date' => now()->addDays(3),
            'status' => EventStatus::Planned,
        ]);

        $req = LogisticRequest::create([
            'request_number' => 'REQ-TEST-001',
            'event_id' => $event->id,
            'coordinator_id' => $coord->id,
            'requested_date' => now(),
            'delivery_date' => now()->addDay(),
            'destination' => 'Bandung',
            'status' => 'approved',
        ]);

        $dist = Distribution::create([
            'distribution_number' => 'DST-TEST-001',
            'logistic_request_id' => $req->id,
            'event_id' => $event->id,
            'field_officer_id' => $officerB->id,
            'destination' => 'Bandung',
            'delivery_date' => now()->addDay(),
            'status' => 'ready',
        ]);

        $this->actingAs($officerA)
            ->post(route('distributions.status', $dist), ['status' => 'picked_up'])
            ->assertForbidden();
    }
}
