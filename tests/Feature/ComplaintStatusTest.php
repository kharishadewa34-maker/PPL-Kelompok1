<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ComplaintStatusTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_view_detail_and_advance_status_in_order(): void
    {
        $reporter = User::factory()->create(['name' => 'Andi']);
        $complaint = Complaint::factory()->for($reporter, 'reporter')->create([
            'description' => 'Keran air bocor.',
            'status' => 'diajukan',
            'created_at' => '2026-12-13 08:00:00',
        ]);
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $detail = route('admin.complaints.show', $complaint);
        $update = route('admin.complaints.status.update', $complaint);
        $list = route('admin.complaints.index');

        $this->get($detail)->assertOk()
            ->assertSeeInOrder(['Andi', '13/12/2026', 'Diajukan', 'Keran air bocor.', 'Proses Keluhan']);

        $this->patch($update, ['status' => 'diproses', 'status_note' => 'Teknisi ditugaskan.'])->assertRedirect($detail);
        $this->assertDatabaseHas('complaint_followups', ['complaint_id' => $complaint->id, 'note' => 'Teknisi ditugaskan.']);
        $this->get($detail)->assertSeeInOrder(['Diproses', 'Tandai Selesai']);
        $this->get($list)->assertSee('Diproses');

        $this->patch($update, ['status' => 'selesai'])->assertRedirect($detail);
        $this->get($detail)->assertSee('Selesai')->assertDontSee('Tandai Selesai');
        $this->get($list)->assertSee('Selesai');
        $this->assertSame('selesai', $complaint->refresh()->status);
    }

    public function test_invalid_skipped_and_repeated_status_changes_are_rejected(): void
    {
        $complaint = Complaint::factory()->create(['status' => 'diajukan']);
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $update = route('admin.complaints.status.update', $complaint);

        $this->patch($update, ['status' => 'unknown'])->assertSessionHasErrors('status');
        $this->patch($update, ['status' => 'selesai', 'status_note' => 'Tidak boleh tersimpan.'])->assertSessionHasErrors('status');
        $this->assertDatabaseMissing('complaint_followups', ['complaint_id' => $complaint->id, 'note' => 'Tidak boleh tersimpan.']);
        $this->assertSame('diajukan', $complaint->refresh()->status);

        $this->patch($update, ['status' => 'diproses'])->assertSessionHasNoErrors();
        $this->patch($update, ['status' => 'diproses'])->assertSessionHasErrors('status');
        $this->assertSame('diproses', $complaint->refresh()->status);

        $this->patch($update, ['status' => 'selesai'])->assertSessionHasNoErrors();
        $this->patch($update, ['status' => 'diproses'])->assertSessionHasErrors('status');
        $this->assertSame('selesai', $complaint->refresh()->status);
    }

    public function test_penghuni_cannot_view_or_update_complaint_details(): void
    {
        $reporter = User::factory()->create(['role' => 'penghuni']);
        $complaint = Complaint::factory()->for($reporter, 'reporter')->create();
        $this->actingAs($reporter);

        $this->get(route('admin.complaints.show', $complaint))->assertForbidden();
        $this->patch(route('admin.complaints.status.update', $complaint), ['status' => 'diproses'])
            ->assertForbidden();
    }
}
