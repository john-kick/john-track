<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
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

    public function test_guest_redirect_uses_https_behind_a_trusted_proxy(): void
    {
        config(['trustedproxy.proxies' => '192.0.2.10']);

        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.10'])
            ->get('http://workspace.example/', [
                'X-Forwarded-Proto' => 'https',
            ])
            ->assertStatus(302)
            ->assertHeader('Location', 'https://workspace.example/login');
    }

    public function test_authenticated_user_accessing_homepage_stays(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Home'));
    }

    public function test_logging_in_grants_access(): void
    {
        $password = 'TestPassword123!';
        $user = User::factory()->create(['password' => $password]);
        $this->from('/login')->post('/login', [
            'username' => $user['username'],
            'password' => $password
        ])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
        $this->get('/')->assertStatus(200);

        // Opening the login route redirects to homepage
        $this->get('/login')->assertRedirect('/');
    }

    public function test_user_logging_out_loses_homepage_rights(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/logout');
        $this->assertGuest();

        $this->get('/')->assertRedirect('/login');
    }
}
