<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_login_page_is_available(): void
    {
        $this->get('/login')->assertOk()->assertSee('Kata sandi');
    }

    public function test_login_requires_valid_credentials(): void
    {
        $this->post('/login', ['email' => 'invalid', 'password' => ''])
            ->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_guests_are_redirected_to_login_from_protected_pages(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/penghuni')->assertRedirect(route('login'));
    }

    public function test_admin_can_login_and_reach_admin_page(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('dashboard'));
        $this->get('/dashboard')->assertRedirect(route('admin.dashboard'));
        $this->get('/admin')->assertOk()->assertSee('Verifikasi Pembayaran')->assertDontSee('Pembayaran Saya');
        $this->assertAuthenticatedAs($user);
    }

    public function test_penghuni_without_profile_cannot_access_tenant_features(): void
    {
        $user = User::factory()->create(['role' => 'penghuni']);

        $this->actingAs($user)->get(route('penghuni.dashboard'))->assertForbidden()->assertSee('Akun belum terhubung');
        $this->get(route('penghuni.complaints.create'))->assertForbidden();
    }

    public function test_penghuni_can_login_and_reach_penghuni_page(): void
    {
        $user = User::factory()->has(Tenant::factory())->create(['role' => 'penghuni']);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('dashboard'));
        $this->get('/dashboard')->assertRedirect(route('penghuni.dashboard'));
        $this->get('/penghuni')->assertOk()->assertSee('Pembayaran Saya')->assertDontSee('Verifikasi Pembayaran');
        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_account_without_a_recognized_role_cannot_login(): void
    {
        $user = User::factory()->create(['role' => null]);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_users_cannot_access_the_other_roles_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $penghuni = User::factory()->create(['role' => 'penghuni']);

        $this->actingAs($admin)->get('/penghuni')->assertForbidden();
        $this->actingAs($penghuni)->get('/admin')->assertForbidden();
    }

    public function test_login_attempts_are_limited_and_reset_after_timeout(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong']);
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->travel(61)->seconds();
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_logout_ends_the_session(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
        $this->get('/admin')->assertRedirect(route('login'));
    }
}
