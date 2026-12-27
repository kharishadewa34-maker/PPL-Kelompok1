<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\Lease;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_dashboard_counts_current_room_tenant_and_complaint_data(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        Room::factory()->create(['is_available' => false]);
        Room::factory()->create(['is_available' => true]);
        Tenant::factory()->create();
        $complaint = Complaint::factory()->create(['status' => 'diproses']);
        Complaint::factory()->create(['status' => 'diajukan']);
        Complaint::factory()->create(['status' => 'selesai']);

        $this->get(route('admin.dashboard'))->assertOk()
            ->assertSeeInOrder(['Total Kamar', '>2</span>', 'Kamar Tersedia', '>1</span>', 'Total Penghuni', '>1</span>', 'Keluhan Belum Selesai', '>2</span>'], false);

        $this->post(route('admin.rooms.store'), ['number' => 'ZZ-101', 'monthly_rate' => 800000, 'is_available' => '1'])
            ->assertRedirect(route('admin.rooms.index'));
        $this->post(route('admin.tenants.store'), ['name' => 'Andi Uji', 'identity_number' => '0001'])
            ->assertRedirect(route('admin.tenants.index'));
        $this->patch(route('admin.complaints.status.update', $complaint), ['status' => 'selesai'])
            ->assertRedirect(route('admin.complaints.show', $complaint));

        $this->get(route('admin.dashboard'))->assertOk()
            ->assertSeeInOrder(['Total Kamar', '>3</span>', 'Kamar Tersedia', '>2</span>', 'Total Penghuni', '>2</span>', 'Keluhan Belum Selesai', '>1</span>'], false);
    }

    public function test_available_room_count_excludes_active_leases(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $occupied = Room::factory()->create(['is_available' => true]);
        $future = Room::factory()->create(['is_available' => true]);
        Lease::factory()->for($occupied)->create([
            'starts_on' => today()->subDay(),
            'ends_on' => today(),
        ]);
        Lease::factory()->for($future)->create([
            'starts_on' => today()->addDay(),
            'ends_on' => today()->addMonth(),
        ]);

        $this->get(route('admin.dashboard'))->assertOk()
            ->assertSeeInOrder(['Total Kamar', '>2</span>', 'Kamar Tersedia', '>1</span>'], false);
    }

    public function test_empty_dashboard_displays_zero_for_each_summary(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->get(route('admin.dashboard'))->assertOk()
            ->assertSeeInOrder(['Total Kamar', '>0</span>', 'Kamar Tersedia', '>0</span>', 'Total Penghuni', '>0</span>', 'Keluhan Belum Selesai', '>0</span>'], false);
    }

    public function test_penghuni_cannot_view_admin_summary(): void
    {
        $this->actingAs(User::factory()->has(Tenant::factory())->create(['role' => 'penghuni']));

        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('penghuni.dashboard'))->assertOk()->assertDontSee('Total Penghuni');
    }
}
