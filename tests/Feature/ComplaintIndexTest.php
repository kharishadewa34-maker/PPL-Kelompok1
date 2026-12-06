<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ComplaintIndexTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_view_complaints_and_their_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $reporter = User::factory()->create(['role' => 'penghuni', 'name' => 'Andi']);
        Complaint::factory()->for($reporter, 'reporter')->create([
            'description' => 'Keran air bocor.',
            'status' => 'diproses',
        ]);

        $this->actingAs($admin)->get(route('admin.complaints.index'))
            ->assertOk()
            ->assertSeeInOrder(['Andi', 'Keran air bocor.', 'Diproses']);
    }

    public function test_admin_sees_an_empty_state_when_no_complaints_exist(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.complaints.index'))
            ->assertOk()
            ->assertSee('Belum ada keluhan.');
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.complaints.index'))->assertRedirect(route('login'));
    }

    public function test_penghuni_cannot_access_complaint_management(): void
    {
        $penghuni = User::factory()->create(['role' => 'penghuni']);

        $this->actingAs($penghuni)->get(route('admin.complaints.index'))->assertForbidden();
    }
}
