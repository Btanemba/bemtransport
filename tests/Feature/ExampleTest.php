<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('<link rel="manifest" href="'.asset('images/site.webmanifest').'?v='.filemtime(public_path('images/site.webmanifest')).'">', false);
        $response->assertSee('<meta name="theme-color" content="#ADD8E6">', false);
        $response->assertSee('<script src="'.asset('js/app-install.js').'?v='.filemtime(public_path('js/app-install.js')).'" defer></script>', false);
        $response->assertSee('<link rel="apple-touch-icon" href="'.asset('images/apple-touch-icon.png').'?v='.filemtime(public_path('images/apple-touch-icon.png')).'">', false);
    }

    public function test_public_navigation_shows_member_login_to_guests(): void
    {
        $response = $this->get(route('home'))->assertOk();

        $this->assertSame(2, substr_count($response->getContent(), 'href="'.backpack_url('login').'"'));
        $this->assertSame(2, substr_count($response->getContent(), '>Member Login</a>'));
        $response->assertDontSee('Member Portal');
        $response->assertDontSee('href="'.route('backpack.dashboard').'"', false);
    }

    public function test_public_navigation_shows_dashboard_to_signed_in_users(): void
    {
        $response = $this->actingAs(User::factory()->make(), 'backpack')
            ->get(route('home'))
            ->assertOk();

        $this->assertSame(2, substr_count($response->getContent(), 'href="'.route('backpack.dashboard').'"'));
        $response->assertDontSee('Staff Portal');
    }

    public function test_backpack_login_uses_bem_transport_branding(): void
    {
        $response = $this->get('/admin/login');

        $response->assertOk();
        $response->assertSee('BEM Transport');
        $response->assertSee('Better journeys start here.');
        $response->assertSee('<script src="'.asset('js/app-install.js').'?v='.filemtime(public_path('js/app-install.js')).'" defer></script>', false);
        $response->assertSee('<link rel="manifest" href="'.asset('images/site.webmanifest').'?v='.filemtime(public_path('images/site.webmanifest')).'">', false);
        $response->assertSee('<meta name="theme-color" content="#ADD8E6">', false);
        $response->assertSee('action="'.route('backpack.auth.login').'"', false);
    }

    public function test_backpack_registration_uses_bem_transport_branding(): void
    {
        $response = $this->get('/admin/register');

        $response->assertOk();
        $response->assertSee('bem-register-page');
        $response->assertSee('action="'.route('backpack.auth.register').'"', false);
        $response->assertSee('name="password_confirmation"', false);
        $response->assertSee('href="'.route('backpack.auth.login').'"', false);
    }

    public function test_sidebar_logout_appears_after_navigation(): void
    {
        $response = $this->actingAs(User::factory()->make())->get('/admin/dashboard');

        $response->assertOk();
        $response->assertSeeInOrder(['Dashboard', 'class="nav-link text-danger bem-sidebar-logout"', 'href="'.backpack_url('logout').'"'], false);
    }

    public function test_backpack_logout_redirects_to_home(): void
    {
        $response = $this->actingAs(User::factory()->create(), 'backpack')->get(backpack_url('logout'));

        $response->assertRedirect(route('home'));
        $this->assertGuest('backpack');
    }
}
