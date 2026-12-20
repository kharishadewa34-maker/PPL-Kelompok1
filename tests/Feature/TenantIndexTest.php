<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TenantIndexTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_view_tenants_and_their_contact_information(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Tenant::factory()->create(['name' => 'Budi', 'contact' => null]);
        Tenant::factory()->create(['name' => 'Andi', 'contact' => '081234567890', 'identity_number' => '9000000000000001']);

        $this->actingAs($admin)->get(route('admin.tenants.index'))
            ->assertOk()
            ->assertSeeInOrder(['Andi', '081234567890', 'Budi', 'Belum dicatat'])
            ->assertDontSee('9000000000000001');
    }

    public function test_admin_sees_an_empty_state_when_no_tenants_exist(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.tenants.index'))
            ->assertOk()
            ->assertSee('Belum ada data penghuni.');
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.tenants.index'))->assertRedirect(route('login'));
    }

    public function test_penghuni_cannot_access_tenant_management(): void
    {
        $penghuni = User::factory()->create(['role' => 'penghuni']);

        $this->actingAs($penghuni)->get(route('admin.tenants.index'))->assertForbidden();
    }
}
