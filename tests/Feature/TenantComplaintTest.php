<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\Facility;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TenantComplaintTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_penghuni_can_submit_complaint_as_themselves_and_track_admin_status_updates(): void
    {
        $penghuni = User::factory()->has(Tenant::factory())->create(['role' => 'penghuni']);
        $otherPenghuni = User::factory()->has(Tenant::factory())->create(['role' => 'penghuni']);
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($penghuni);
        $this->get(route('penghuni.complaints.index'))->assertOk()->assertSee('Belum ada keluhan.');
        $this->get(route('penghuni.complaints.create'))->assertOk()->assertSee('Isi keluhan');

        $facility = Facility::factory()->create();
        $this->post(route('penghuni.complaints.store'), [
            'facility_id' => $facility->id,
            'description' => 'Keran kamar bocor.',
            'user_id' => $otherPenghuni->id,
            'status' => 'selesai',
        ])->assertRedirect(route('penghuni.complaints.index'))->assertSessionHas('success');

        $complaint = Complaint::firstOrFail();
        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'user_id' => $penghuni->id,
            'description' => 'Keran kamar bocor.',
            'status' => 'diajukan',
        ]);
        $this->get(route('penghuni.complaints.index'))->assertOk()->assertSeeInOrder(['Keran kamar bocor.', 'Diajukan']);

        $this->actingAs($admin)->get(route('admin.complaints.index'))->assertOk()->assertSee('Keran kamar bocor.');
        $this->patch(route('admin.complaints.status.update', $complaint), ['status' => 'diproses'])->assertSessionHasNoErrors();
        $this->post(route('admin.complaints.followup.store', $complaint), ['note' => 'Teknisi dijadwalkan besok.'])->assertSessionHasNoErrors();
        $this->actingAs($penghuni)->get(route('penghuni.complaints.show', $complaint))
            ->assertOk()->assertSee('Diproses')->assertSee('Teknisi dijadwalkan besok.')->assertSee($facility->name);
        $this->actingAs($admin)->patch(route('admin.complaints.status.update', $complaint), ['status' => 'selesai'])->assertSessionHasNoErrors();
        $this->actingAs($penghuni)->get(route('penghuni.complaints.index'))->assertOk()->assertSeeInOrder(['Keran kamar bocor.', 'Selesai']);
    }

    public function test_history_and_details_are_limited_to_the_authenticated_penghuni(): void
    {
        $penghuni = User::factory()->has(Tenant::factory())->create(['role' => 'penghuni']);
        $ownComplaint = Complaint::factory()->for($penghuni, 'reporter')->create(['description' => '<script>alert(1)</script>']);
        $otherComplaint = Complaint::factory()->create(['description' => 'Keluhan pribadi penghuni lain.']);
        $this->actingAs($penghuni);

        $this->get(route('penghuni.complaints.index'))
            ->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee($otherComplaint->description);
        $this->get(route('penghuni.complaints.show', $ownComplaint))
            ->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
        $this->get(route('penghuni.complaints.show', $otherComplaint))->assertNotFound();
    }

    public function test_empty_or_overlong_complaints_are_rejected(): void
    {
        $this->actingAs(User::factory()->has(Tenant::factory())->create(['role' => 'penghuni']));

        $this->post(route('penghuni.complaints.store'), ['description' => '   '])
            ->assertSessionHasErrors(['description' => 'Isi keluhan wajib diisi.']);
        $this->post(route('penghuni.complaints.store'), ['description' => str_repeat('a', 2001)])
            ->assertSessionHasErrors(['description' => 'Isi keluhan maksimal 2000 karakter.']);
        $this->assertDatabaseCount('complaints', 0);
    }

    public function test_guests_and_admins_cannot_submit_complaints_as_penghuni(): void
    {
        $complaint = Complaint::factory()->create();
        $this->get(route('penghuni.complaints.index'))->assertRedirect(route('login'));
        $this->post(route('penghuni.complaints.store'), ['description' => 'Keluhan'])->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->get(route('penghuni.complaints.index'))->assertForbidden();
        $this->get(route('penghuni.complaints.create'))->assertForbidden();
        $this->get(route('penghuni.complaints.show', $complaint))->assertForbidden();
        $this->post(route('penghuni.complaints.store'), ['description' => 'Keluhan'])->assertForbidden();
        $this->assertDatabaseCount('complaints', 1);
    }
}
