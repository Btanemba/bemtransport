<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_backpack_login_uses_bem_transport_branding(): void
    {
        $response = $this->get('/admin/login');

        $response->assertOk();
        $response->assertSee('BEM Transport');
        $response->assertSee('Better journeys start here.');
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
}
