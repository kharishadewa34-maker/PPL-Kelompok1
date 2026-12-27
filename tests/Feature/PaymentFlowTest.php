<?php

namespace Tests\Feature;

use App\Models\Bill;
use App\Models\Lease;
use App\Models\Payment;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentFlowTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_confirmation_can_leave_the_bill_unpaid(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'penghuni']);
        $tenant = Tenant::factory()->for($owner)->create();
        $bill = Bill::factory()->for(Lease::factory()->for($tenant))->create(['status' => 'belum_lunas']);
        $payment = Payment::factory()->for($bill)->create();

        $this->actingAs($admin)->patch(route('admin.payments.verify', $payment), [
            'decision' => 'confirmed',
            'review_note' => 'Transfer diterima, kewajiban belum terpenuhi.',
        ])->assertRedirect(route('admin.payments.index'));

        $this->assertNotNull($payment->refresh()->confirmed_at);
        $this->assertSame('belum_lunas', $bill->refresh()->status);
        $this->assertDatabaseMissing('bill_status_histories', ['bill_id' => $bill->id, 'status_after' => 'lunas']);
        $this->get(route('admin.payments.show', $payment))->assertOk()->assertSee('Transfer diterima');
        $this->actingAs($owner)->get(route('penghuni.payments.index'))->assertOk()->assertSee('Tagihan belum lunas');
        $this->get(route('admin.payments.show', $payment))->assertForbidden();
    }

    public function test_submission_and_verification_preserve_ownership_and_history(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create(['role' => 'penghuni']);
        $other = User::factory()->has(Tenant::factory())->create(['role' => 'penghuni']);
        $admin = User::factory()->create(['role' => 'admin']);
        $tenant = Tenant::factory()->for($owner)->create();
        $bill = Bill::factory()->for(Lease::factory()->for($tenant))->create(['status' => 'belum_lunas']);

        $this->actingAs($other)->post(route('penghuni.payments.store', $bill), ['information' => 'Transfer bank'])->assertNotFound();
        $this->actingAs($owner)->get(route('penghuni.payments.create', $bill))->assertOk();
        $this->post(route('penghuni.payments.store', $bill), [
            'information' => 'Transfer bank',
            'proof' => UploadedFile::fake()->create('bukti.pdf', 10, 'application/pdf'),
        ])->assertRedirect(route('penghuni.bills.index'));
        $this->post(route('penghuni.payments.store', $bill), ['information' => 'Duplikat'])->assertSessionHasErrors('information');
        $payment = Payment::firstOrFail();
        Storage::disk('local')->assertExists($payment->proof_path);
        $this->get(route('penghuni.payments.index'))->assertOk()->assertDontSee('Transfer bank');
        $this->get(route('admin.payments.proof', $payment))->assertForbidden();
        $this->patch(route('admin.payments.verify', $payment))->assertForbidden();

        $this->actingAs($admin)->get(route('admin.payments.index'))->assertOk()->assertSee('Transfer bank');
        $this->get(route('admin.payments.proof', $payment))->assertOk()->assertDownload();
        $this->patch(route('admin.payments.verify', $payment), ['decision' => 'pending'])->assertSessionHasErrors('review_note');
        $this->patch(route('admin.payments.verify', $payment), [
            'decision' => 'pending',
            'review_note' => 'Bukti transfer belum jelas.',
        ])->assertRedirect(route('admin.payments.index'));
        $this->assertNull($payment->refresh()->confirmed_at);
        $this->assertSame('belum_lunas', $bill->refresh()->status);
        $this->assertDatabaseHas('payment_status_histories', ['payment_id' => $payment->id, 'status_before' => null, 'status_after' => null, 'review_note' => 'Bukti transfer belum jelas.']);
        $this->patch(route('admin.payments.verify', $payment), ['decision' => 'paid'])->assertRedirect(route('admin.payments.index'));
        $this->patch(route('admin.payments.verify', $payment), ['decision' => 'paid'])->assertSessionHasErrors('decision');

        $this->assertSame('lunas', $bill->refresh()->status);
        $this->assertDatabaseCount('payment_status_histories', 3);
        $this->assertDatabaseHas('bill_status_histories', ['bill_id' => $bill->id, 'status_after' => 'lunas']);
        $this->actingAs($owner)->get(route('penghuni.payments.index'))->assertOk()->assertSee('Transfer bank');
        $this->actingAs($other)->get(route('penghuni.payments.index'))->assertOk()->assertDontSee('Transfer bank');
    }
}
