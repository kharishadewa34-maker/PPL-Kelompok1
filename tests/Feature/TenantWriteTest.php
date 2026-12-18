<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TenantWriteTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_add_and_edit_a_tenant(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->get(route('admin.tenants.create'))->assertOk();

        $this->followingRedirects()->post(route('admin.tenants.store'), [
            'name' => 'Budi Uji',
            'identity_number' => '001234567890',
        ])->assertOk()->assertSeeInOrder(['Budi Uji', 'Belum dicatat']);

        $tenant = Tenant::where('name', 'Budi Uji')->firstOrFail();
        $this->assertSame('001234567890', $tenant->identity_number);
        $this->assertNull($tenant->contact);
        $this->get(route('admin.tenants.edit', $tenant))->assertOk()->assertSee('001234567890');

        $this->followingRedirects()->patch(route('admin.tenants.update', $tenant), [
            'name' => 'Budi Baru',
            'identity_number' => '001234567890',
            'contact' => '081234567890',
        ])->assertOk()->assertSeeInOrder(['Budi Baru', '081234567890']);

        $this->patch(route('admin.tenants.update', $tenant), [
            'name' => 'Budi Baru',
            'identity_number' => '001234567890',
            'contact' => '',
        ])->assertRedirect(route('admin.tenants.index'));
        $this->assertNull($tenant->refresh()->contact);
    }

    public function test_admin_must_provide_valid_name_and_identity_number(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->post(route('admin.tenants.store'), [
            'contact' => str_repeat('1', 51),
        ])->assertSessionHasErrors(['name', 'identity_number', 'contact']);

        $this->assertDatabaseCount('tenants', 0);
    }

    public function test_penghuni_cannot_add_or_edit_tenants(): void
    {
        $tenant = Tenant::factory()->create();
        $this->actingAs(User::factory()->create(['role' => 'penghuni']));

        $this->get(route('admin.tenants.create'))->assertForbidden();
        $this->post(route('admin.tenants.store'))->assertForbidden();
        $this->get(route('admin.tenants.edit', $tenant))->assertForbidden();
        $this->patch(route('admin.tenants.update', $tenant))->assertForbidden();
    }
}
