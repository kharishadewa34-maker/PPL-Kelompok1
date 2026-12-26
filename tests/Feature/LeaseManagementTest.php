<?php

namespace Tests\Feature;

use App\Models\Bill;
use App\Models\Lease;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class LeaseManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_create_and_edit_lease_and_see_current_occupancy(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 20));
        $tenant = Tenant::factory()->create();
        $room = Room::factory()->create(['number' => 'A-01', 'monthly_rate' => 750000]);
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->get(route('admin.tenants.leases.index', $tenant))->assertOk()->assertSee('Belum ada masa sewa.');
        $this->get(route('admin.tenants.leases.create', $tenant))->assertOk()->assertSee('A-01');
        $data = ['room_id' => $room->id, 'starts_on' => '2026-12-01', 'ends_on' => '2026-12-31'];
        $this->post(route('admin.tenants.leases.store', $tenant), $data)->assertRedirect(route('admin.tenants.leases.index', $tenant));
        $lease = Lease::firstOrFail();
        $this->assertDatabaseHas('leases', ['tenant_id' => $tenant->id, 'room_id' => $room->id, 'monthly_rate' => 750000]);
        $this->assertSame($data['starts_on'], $lease->starts_on->toDateString());
        $this->assertSame($data['ends_on'], $lease->ends_on->toDateString());
        $this->get(route('admin.tenants.leases.index', $tenant))->assertOk()->assertSee('Aktif')->assertSee('Rp 750.000');
        $this->get(route('admin.tenants.index'))->assertOk()->assertSee('A-01');
        $this->get(route('admin.rooms.index'))->assertOk()->assertSee('Terisi');
        $this->assertFalse(Room::available()->whereKey($room->id)->exists());
        $this->get(route('admin.tenants.leases.edit', [$tenant, $lease]))->assertOk()->assertSee('2026-12-31');

        $room->update(['monthly_rate' => 850000]);
        $data['ends_on'] = '2026-12-30';
        $this->patch(route('admin.tenants.leases.update', [$tenant, $lease]), $data)->assertRedirect(route('admin.tenants.leases.index', $tenant));
        $this->assertDatabaseHas('leases', ['id' => $lease->id, 'room_id' => $room->id, 'monthly_rate' => 750000]);
        $this->assertSame($data['ends_on'], $lease->fresh()->ends_on->toDateString());
        $this->travelTo(now()->setDate(2026, 12, 31));
        $this->get(route('admin.rooms.index'))->assertOk()->assertSee('Tersedia')->assertDontSee('Terisi');
        $this->assertTrue(Room::available()->whereKey($room->id)->exists());
    }

    public function test_overlapping_room_and_tenant_periods_are_rejected_and_nonoverlapping_period_is_allowed(): void
    {
        $lease = Lease::factory()->create(['starts_on' => '2026-12-01', 'ends_on' => '2026-12-31']);
        $otherTenant = Tenant::factory()->create();
        $otherRoom = Room::factory()->create();
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->post(route('admin.tenants.leases.store', $otherTenant), [
            'room_id' => $lease->room_id, 'starts_on' => '2026-12-31', 'ends_on' => '2027-01-31',
        ])->assertSessionHasErrors('room_id');
        $this->post(route('admin.tenants.leases.store', $lease->tenant), [
            'room_id' => $otherRoom->id, 'starts_on' => '2026-12-15', 'ends_on' => '2027-01-31',
        ])->assertSessionHasErrors('starts_on');
        $this->post(route('admin.tenants.leases.store', $otherTenant), [
            'room_id' => $lease->room_id, 'starts_on' => '2027-01-01', 'ends_on' => '2027-01-31',
        ])->assertRedirect(route('admin.tenants.leases.index', $otherTenant));
        $this->assertDatabaseCount('leases', 2);
    }

    public function test_lease_edits_preserve_room_and_month_of_existing_bills(): void
    {
        $lease = Lease::factory()->create(['starts_on' => '2026-12-01', 'ends_on' => '2027-01-31']);
        $room = Room::factory()->create();
        Bill::factory()->for($lease)->create(['period' => '2026-12-01']);
        $url = route('admin.tenants.leases.update', [$lease->tenant, $lease]);
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->patch($url, ['room_id' => $room->id, 'starts_on' => '2026-12-01', 'ends_on' => '2027-01-31'])
            ->assertSessionHasErrors('room_id');
        $this->patch($url, ['room_id' => $lease->room_id, 'starts_on' => '2027-01-01', 'ends_on' => '2027-01-31'])
            ->assertSessionHasErrors('starts_on');
        $this->assertSame('2026-12-01', $lease->refresh()->starts_on->toDateString());
        $this->patch($url, ['room_id' => $lease->room_id, 'starts_on' => '2026-12-15', 'ends_on' => '2027-02-15'])
            ->assertRedirect(route('admin.tenants.leases.index', $lease->tenant));
        $this->assertSame('2026-12-15', $lease->refresh()->starts_on->toDateString());
    }

    public function test_invalid_dates_and_manually_unavailable_room_are_rejected(): void
    {
        $tenant = Tenant::factory()->create();
        $room = Room::factory()->create(['is_available' => false]);
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->post(route('admin.tenants.leases.store', $tenant), [
            'room_id' => $room->id, 'starts_on' => '2026-12-31', 'ends_on' => '2026-12-01',
        ])->assertSessionHasErrors('ends_on');
        $this->post(route('admin.tenants.leases.store', $tenant), [
            'room_id' => $room->id, 'starts_on' => '2026-12-01', 'ends_on' => '2026-12-31',
        ])->assertSessionHasErrors('room_id');
        $this->assertDatabaseCount('leases', 0);
    }

    public function test_only_admin_can_manage_leases_and_lease_must_belong_to_selected_tenant(): void
    {
        $lease = Lease::factory()->create();
        $tenant = Tenant::factory()->create();
        $this->get(route('admin.tenants.leases.index', $tenant))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['role' => 'penghuni']));
        $this->get(route('admin.tenants.leases.index', $lease->tenant))->assertForbidden();
        $this->post(route('admin.tenants.leases.store', $tenant))->assertForbidden();
        $this->patch(route('admin.tenants.leases.update', [$lease->tenant, $lease]))->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->get(route('admin.tenants.leases.edit', [$tenant, $lease]))->assertNotFound();
        $this->patch(route('admin.tenants.leases.update', [$tenant, $lease]), [
            'room_id' => $lease->room_id, 'starts_on' => '2026-12-01', 'ends_on' => '2026-12-31',
        ])->assertNotFound();
    }
}
