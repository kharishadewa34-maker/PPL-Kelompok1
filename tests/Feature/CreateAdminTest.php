<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdminTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_is_created_with_a_hashed_password(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Nama', 'Admin Kos')
            ->expectsQuestion('Email', 'ADMIN@EXAMPLE.COM')
            ->expectsQuestion('Kata sandi (minimal 8 karakter)', 'rahasia-kuat')
            ->expectsQuestion('Ulangi kata sandi', 'rahasia-kuat')
            ->assertSuccessful();

        $user = User::where('email', 'admin@example.com')->firstOrFail();
        $this->assertSame('admin', $user->role);
        $this->assertTrue(Hash::check('rahasia-kuat', $user->password));
        $this->assertNotSame('rahasia-kuat', $user->password);
        $this->post('/login', ['email' => 'admin@example.com', 'password' => 'rahasia-kuat'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_input_does_not_create_an_account(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Nama', 'Admin Kos')
            ->expectsQuestion('Email', 'invalid')
            ->expectsQuestion('Kata sandi (minimal 8 karakter)', 'short')
            ->expectsQuestion('Ulangi kata sandi', 'different')
            ->assertFailed();

        $this->assertDatabaseCount('users', 0);
    }

    public function test_existing_email_cannot_be_used_to_create_an_admin(): void
    {
        User::factory()->create(['email' => 'existing@example.com', 'role' => 'penghuni']);

        $this->artisan('admin:create')
            ->expectsQuestion('Nama', 'Admin Kos')
            ->expectsQuestion('Email', 'existing@example.com')
            ->expectsQuestion('Kata sandi (minimal 8 karakter)', 'rahasia-kuat')
            ->expectsQuestion('Ulangi kata sandi', 'rahasia-kuat')
            ->assertFailed();

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseHas('users', ['email' => 'existing@example.com', 'role' => 'penghuni']);
    }
}
