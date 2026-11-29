<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_page_is_available_to_guests(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Auth\\/Register', false);
    }

    public function test_successful_registration_redirects_to_login_without_signing_in(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('status', 'Pendaftaran berhasil. Silakan masuk dengan akun barumu.');
        $this->assertGuest();
        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);

        $this->get('/login')->assertOk();

        $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
    }
}
