<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TenantAccountTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_create_only_one_account_for_a_tenant(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $tenant = Tenant::factory()->create();
        $form = ['email' => 'penghuni@example.test', 'password' => 'example-password', 'password_confirmation' => 'example-password'];

        $this->actingAs($admin)->post(route('admin.tenants.account.store', $tenant), $form)
            ->assertRedirect(route('admin.tenants.account.create', $tenant));
        $this->get(route('admin.tenants.account.create', $tenant))->assertOk()->assertSee($form['email']);
        $this->assertSame('penghuni', $tenant->fresh()->user->role);
        $this->post(route('admin.tenants.account.store', $tenant), ['email' => 'lain@example.test', ...array_slice($form, 1)])
            ->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 2);
    }

    public function test_tenant_cannot_create_an_account_through_the_admin_route(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'penghuni']));
        $this->post(route('admin.tenants.account.store', Tenant::factory()->create()), [])->assertForbidden();
    }
}
