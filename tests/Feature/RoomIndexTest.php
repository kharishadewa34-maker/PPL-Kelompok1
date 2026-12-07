<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RoomIndexTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_view_rooms_and_their_availability(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Room::factory()->create(['number' => 'B-02', 'is_available' => false]);
        Room::factory()->create(['number' => 'A-01', 'monthly_rate' => 750000]);

        $this->actingAs($admin)->get(route('admin.rooms.index'))
            ->assertOk()
            ->assertSeeInOrder(['A-01', 'Rp 750.000', 'Tersedia', 'B-02', 'Tidak tersedia']);
    }

    public function test_admin_sees_an_empty_state_when_no_rooms_exist(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.rooms.index'))
            ->assertOk()
            ->assertSee('Belum ada data kamar.');
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.rooms.index'))->assertRedirect(route('login'));
    }

    public function test_penghuni_cannot_access_room_management(): void
    {
        $penghuni = User::factory()->create(['role' => 'penghuni']);

        $this->actingAs($penghuni)->get(route('admin.rooms.index'))->assertForbidden();
    }
}
