<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_unprotected()
    {
        $this->get('/login')->assertStatus(200);
    }

    public function test_homepage_is_protected(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_authenticated_user_accessing_homepage_stays(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/')->assertStatus(200);
    }

    public function test_logging_in_grants_access(): void
    {
        $password = 'TestPassword123!';
        $user = User::factory()->create(['password' => $password]);
        $this->from('/login')->post('/login', [
            'username' => $user['username'],
            'password' => $password
        ])->assertRedirect('/');

        // Opening the login route redirects to homepage
        $this->actingAs($user)->get('/login')->assertRedirect('/');
    }

    public function test_user_logging_out_loses_homepage_rights(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/logout');
        $this->assertGuest();

        $this->get('/')->assertRedirect('/login');
    }
}
