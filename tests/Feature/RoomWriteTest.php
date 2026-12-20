<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RoomWriteTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_create_and_edit_a_room(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(route('admin.rooms.create'))->assertOk();

        $roomData = ['number' => 'A-01', 'monthly_rate' => 750000, 'is_available' => '1'];
        $this->post(route('admin.rooms.store'), $roomData)->assertRedirect(route('admin.rooms.index'));
        $this->assertDatabaseHas('rooms', $roomData);
        $room = Room::where('number', 'A-01')->firstOrFail();

        $this->get(route('admin.rooms.edit', $room))->assertOk()->assertSee('A-01');
        $roomData['monthly_rate'] = 850000;
        $roomData['is_available'] = '0';
        $this->patch(route('admin.rooms.update', $room), $roomData)->assertRedirect(route('admin.rooms.index'));
        $this->assertDatabaseHas('rooms', ['id' => $room->id, ...$roomData]);
    }

    public function test_admin_cannot_store_invalid_room_data_or_reuse_another_room_number(): void
    {
        $room = Room::factory()->create();
        $otherRoom = Room::factory()->create();
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->post(route('admin.rooms.store'), [
            'number' => $room->number,
            'monthly_rate' => -1,
            'is_available' => 'unknown',
        ])->assertSessionHasErrors(['number', 'monthly_rate', 'is_available']);

        $this->patch(route('admin.rooms.update', $otherRoom), [
            'number' => $room->number,
            'monthly_rate' => 750000,
            'is_available' => '1',
        ])->assertSessionHasErrors('number');
        $this->assertDatabaseCount('rooms', 2);
    }

    public function test_penghuni_cannot_write_rooms(): void
    {
        $room = Room::factory()->create();
        $this->actingAs(User::factory()->create(['role' => 'penghuni']));

        $this->post(route('admin.rooms.store'))->assertForbidden();
        $this->patch(route('admin.rooms.update', $room))->assertForbidden();
    }
}
