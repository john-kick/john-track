<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Encryption\Encrypter;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;

final class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_with_valid_credentials(): void
    {    
        $user = User::factory()->create();

        $this->post('/login', [
            'username' => $user->username,
            'password' => 'password',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_rejects_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->from('/login')
            ->post('/login', [
                'username' => $user->username,
                'password' => 'invalid-password',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('username');

            // Must not be logged in
            $this->assertGuest();
    }

    public function test_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_login_throttling(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'username' => $user->username,
                'password' => 'invalid-password',
            ]);
        }

        // Sixth failed login should result in HTTP 429
        $this->post('/login', [
            'username' => $user->username,
            'password' => 'invalid-password',
        ])->assertStatus(429);
    }

    public function test_registration_is_blocked(): void
    {
        $username = 'test_user';
        $email = 'test@example.com';

        $this->get('/register')->assertNotFound();

        $this->post('/register', [
            'name' => 'Test User',
            'username' => $username,
            'email' => $email,
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertNotFound();

        $this->assertDatabaseMissing('users', ['username' => $username]);
    }

    public function test_login_rejects_missing_csrf_token(): void
    {
        $this->enforceCsrf();
        $user = User::factory()->create();

        $this->post('/login', [
            'username' => $user->username,
            'password' => 'password',
        ])->assertStatus(419);

        $this->assertGuest();
    }

    public function test_logout_rejects_missing_csrf_token(): void
    {
        $this->enforceCsrf();
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertStatus(419);
        
        $this->assertAuthenticatedAs($user);
    }

    private function enforceCsrf(): void
    {
        $middleware = new class($this->app, $this->app->make(Encrypter::class)) extends PreventRequestForgery {
            protected function runningUnitTests(): bool
            {
                return false;
            }
        };

        $this->app->instance(PreventRequestForgery::class, $middleware);
    }
}
