<?php

namespace Tests\Feature;

use App\Models\Bill;
use App\Models\Lease;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class BillIndexTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_view_empty_and_populated_bill_list(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->get(route('admin.bills.index'))->assertOk()->assertSee('Belum ada data tagihan.');

        $lease = Lease::factory()->for(Tenant::factory(['name' => 'Andi Uji']))
            ->for(Room::factory(['number' => 'A-101']))->create();
        Bill::factory()->for($lease)->create([
            'period' => '2026-12-01',
            'amount' => 850000,
        ]);
        Bill::factory()->create(['status' => 'lunas']);

        $this->get(route('admin.bills.index'))->assertOk()
            ->assertSee('Andi Uji')->assertSee('A-101')->assertSee('Desember 2026')
            ->assertSee('Rp 850.000')->assertSee('Belum Lunas')->assertSee('>Lunas<', false);
    }

    public function test_guest_and_penghuni_cannot_view_admin_bill_list(): void
    {
        $this->get(route('admin.bills.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['role' => 'penghuni']));
        $this->get(route('admin.bills.index'))->assertForbidden();
    }
}
