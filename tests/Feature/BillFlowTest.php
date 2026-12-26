<?php

namespace Tests\Feature;

use App\Models\Bill;
use App\Models\Lease;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class BillFlowTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_creates_one_bill_per_lease_and_month_with_an_initial_history(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $lease = Lease::factory()->create(['starts_on' => '2026-12-15', 'ends_on' => '2027-01-15', 'monthly_rate' => 825000]);

        $this->post(route('admin.bills.store', $lease), ['period' => '2026-11'])->assertSessionHasErrors('period');
        $this->post(route('admin.bills.store', $lease), ['period' => '2026-12'])->assertRedirect(route('admin.bills.index'));
        $this->post(route('admin.bills.store', $lease), ['period' => '2026-12'])->assertSessionHasErrors('period');

        $this->assertDatabaseCount('bills', 1);
        $this->assertDatabaseHas('bills', ['lease_id' => $lease->id, 'amount' => 825000]);
        $this->assertSame('2026-12-01', Bill::firstOrFail()->period->toDateString());
        $this->assertDatabaseHas('bill_status_histories', ['bill_id' => Bill::firstOrFail()->id, 'status_after' => 'belum_lunas']);
    }

    public function test_tenant_bill_list_only_shows_bills_linked_to_that_account(): void
    {
        $account = User::factory()->create(['role' => 'penghuni']);
        $tenant = Tenant::factory()->for($account)->create();
        $ownBill = Bill::factory()->for(Lease::factory()->for($tenant))->create(['amount' => 825000]);
        $otherBill = Bill::factory()->create(['amount' => 900000]);

        $this->actingAs($account)->get(route('penghuni.bills.index'))
            ->assertOk()->assertSee('Rp 825.000')->assertDontSee('Rp 900.000');
        $this->get(route('penghuni.bills.show', $ownBill))->assertOk()->assertSee('Rp 825.000');
        $this->get(route('penghuni.bills.show', $otherBill))->assertNotFound();
    }
}
