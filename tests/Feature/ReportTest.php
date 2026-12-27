<?php

namespace Tests\Feature;

use App\Models\Bill;
use App\Models\Lease;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_report_counts_activity_for_selected_period_and_requires_admin(): void
    {
        $range = ['start' => '2026-12-15', 'end' => '2026-12-31'];
        $lease = Lease::factory()->create(['starts_on' => '2026-11-01', 'ends_on' => '2026-12-15']);
        $bill = Bill::factory()->for($lease)->create(['period' => '2026-12-01']);
        $previousBill = Bill::factory()->for($lease)->create(['period' => '2026-11-01']);
        Payment::factory()->for($bill)->create(['confirmed_at' => '2026-12-31 23:59:59']);
        Payment::factory()->for($previousBill)->create(['confirmed_at' => '2027-01-01 00:00:00']);

        $this->actingAs(User::factory()->create(['role' => 'penghuni']))
            ->get(route('admin.reports.index', $range))->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('admin.reports.index', $range))->assertOk()->assertSeeTextInOrder(['Periode aktif', '15 Desember 2026', '31 Desember 2026'])->assertViewHas('summary', [
                'Kamar disewa' => 1,
                'Penghuni dengan masa sewa' => 1,
                'Tagihan bulanan' => 1,
                'Pembayaran terverifikasi' => 1,
            ]);
        $this->get(route('admin.reports.index', ['start' => '2026-12-31', 'end' => '2026-12-15']))
            ->assertSessionHasErrors('end');
    }
}
