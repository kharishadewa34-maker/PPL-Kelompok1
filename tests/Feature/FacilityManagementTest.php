<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class FacilityManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_list_create_and_update_facilities(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->get(route('admin.facilities.index'))->assertOk()->assertSee('Belum ada data fasilitas.');
        $this->get(route('admin.facilities.create'))->assertOk()->assertSee('Nama fasilitas');

        $data = ['name' => 'Dapur bersama', 'description' => 'Dapur untuk penghuni.'];
        $this->post(route('admin.facilities.store'), $data)->assertRedirect(route('admin.facilities.index'));
        $this->assertDatabaseHas('facilities', $data);
        $facility = Facility::where('name', $data['name'])->firstOrFail();

        $this->get(route('admin.facilities.index'))->assertOk()->assertSee($data['name'])->assertSee($data['description']);
        $this->get(route('admin.facilities.edit', $facility))->assertOk()->assertSee($data['description']);
        $updated = ['name' => 'Dapur umum', 'description' => null];
        $this->patch(route('admin.facilities.update', $facility), $updated)->assertRedirect(route('admin.facilities.index'));
        $this->assertDatabaseHas('facilities', ['id' => $facility->id, ...$updated]);
    }

    public function test_facility_data_is_validated_on_create_and_update(): void
    {
        $facility = Facility::factory()->create();
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->post(route('admin.facilities.store'), [])->assertSessionHasErrors(['name']);
        $this->patch(route('admin.facilities.update', $facility), [
            'name' => str_repeat('a', 151),
            'description' => str_repeat('a', 1001),
        ])->assertSessionHasErrors(['name', 'description']);
        $this->assertDatabaseHas('facilities', ['id' => $facility->id, 'name' => $facility->name]);
        $this->assertDatabaseCount('facilities', 1);
    }

    public function test_guest_is_redirected_and_penghuni_cannot_manage_facilities(): void
    {
        $facility = Facility::factory()->create();
        $this->get(route('admin.facilities.index'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create(['role' => 'penghuni']));
        $this->get(route('admin.facilities.index'))->assertForbidden();
        $this->get(route('admin.facilities.create'))->assertForbidden();
        $this->get(route('admin.facilities.edit', $facility))->assertForbidden();
        $this->post(route('admin.facilities.store'))->assertForbidden();
        $this->patch(route('admin.facilities.update', $facility))->assertForbidden();
    }
}
