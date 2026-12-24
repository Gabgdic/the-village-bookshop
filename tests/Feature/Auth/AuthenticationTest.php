<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_actions_use_the_auth_routes(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('login').'"', false)
            ->assertSee('href="'.route('register').'"', false)
            ->assertSee('class="hero-photo"', false)
            ->assertSee('class="brand-tagline"', false)
            ->assertDontSee('class="header-photo"', false);
    }

    public function test_auth_pages_do_not_show_a_back_to_home_link(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('Back to the bookshop')
            ->assertDontSee('Continue with Google');

        $this->get(route('register'))
            ->assertOk()
            ->assertDontSee('Back to the bookshop')
            ->assertDontSee('Continue with Google');

        $this->get('/auth/google/redirect')->assertNotFound();
        $this->get('/auth/google/callback')->assertNotFound();
    }

    public function test_all_roles_use_the_single_login_page(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Sign In')
            ->assertSee('action="'.route('login').'"', false)
            ->assertDontSee('Admin sign in');

        $this->get('/admin/login')->assertNotFound();
    }

    public function test_legacy_oauth_schema_is_preserved_safely(): void
    {
        $this->assertTrue(Schema::hasColumn('users', 'google_id'));
        $this->assertFalse(Schema::hasColumn('users', 'facebook_id'));
    }

    public function test_user_can_register_with_a_non_gmail_address(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Reader One',
            'email' => 'READER@example.com',
            'password' => 'Bookshop9!password',
            'password_confirmation' => 'Bookshop9!password',
            'role' => User::ROLE_ADMIN,
        ]);

        $response->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'reader@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);
        $user = User::where('email', 'reader@example.com')->firstOrFail();
        $this->assertTrue(Hash::check(
            'Bookshop9!password',
            $user->password,
        ));
    }

    public function test_registration_rejects_passwords_missing_each_strength_requirement(): void
    {
        foreach (['Ab1!xyz', 'bookshop9!', 'Bookshop!!', 'Bookshop99'] as $password) {
            $this->from(route('register'))
                ->post(route('register'), [
                    'name' => 'Reader One',
                    'email' => 'reader@gmail.com',
                    'password' => $password,
                    'password_confirmation' => $password,
                ])
                ->assertRedirect(route('register'))
                ->assertSessionHasErrors('password');
        }
    }

    public function test_guest_admin_pages_redirect_to_the_single_login_page(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_not_found_errors_use_the_bookshop_theme(): void
    {
        config(['app.debug' => false]);

        $this->get('/missing-shelf')
            ->assertNotFound()
            ->assertSee('404')
            ->assertSee('We could not find that page.')
            ->assertSee('Return to the bookshop');
    }

    public function test_server_errors_use_the_bookshop_theme(): void
    {
        $this->view('errors.500', [
            'exception' => new \Symfony\Component\HttpKernel\Exception\HttpException(500),
        ])
            ->assertSee('500')
            ->assertSee('Something went wrong behind the shelves.')
            ->assertSee('Return to the bookshop');
    }

    public function test_customer_can_open_customer_pages_but_not_admin_pages(): void
    {
        $customer = User::factory()->create();

        config(['app.debug' => false]);

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertForbidden()
            ->assertSee('This page is off-limits.');

        $this->get(route('customer.dashboard'))->assertOk();
    }

    public function test_admin_can_sign_in_and_only_open_the_admin_area(): void
    {
        $admin = User::factory()->create(['password' => 'bookshop-password']);
        $admin->forceFill(['role' => User::ROLE_ADMIN])->save();

        $this->post(route('login'), [
            'email' => strtoupper($admin->email),
            'password' => 'bookshop-password',
            'remember' => '1',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('home'))->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Admin area');
        $this->get(route('customer.dashboard'))->assertForbidden();
    }

    public function test_existing_user_can_be_promoted_to_admin_with_console_command(): void
    {
        $user = User::factory()->create(['email' => 'reader@example.com']);

        $this->artisan('users:make-admin', ['email' => 'READER@example.com'])
            ->assertSuccessful();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => User::ROLE_ADMIN,
        ]);
    }

    public function test_database_seeder_creates_and_updates_the_configured_admin(): void
    {
        $existingUser = User::factory()->create(['email' => 'admin@bookshop.test']);

        Config::set([
            'admin.name' => 'Bookshop Admin',
            'admin.email' => 'ADMIN@bookshop.test',
            'admin.password' => 'secure-admin-password',
        ]);

        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseHas('users', [
            'id' => $existingUser->id,
            'name' => 'Bookshop Admin',
            'email' => 'admin@bookshop.test',
            'role' => User::ROLE_ADMIN,
        ]);
        $this->assertTrue(Hash::check(
            'secure-admin-password',
            $existingUser->fresh()->password,
        ));
        $this->assertNotNull($existingUser->fresh()->email_verified_at);

        $this->post(route('login'), [
            'email' => 'admin@bookshop.test',
            'password' => 'secure-admin-password',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_registration_rejects_an_email_already_registered_with_different_case(): void
    {
        User::factory()->create(['email' => 'reader@example.com']);

        $this->post(route('register'), [
            'name' => 'Another Reader',
            'email' => 'READER@example.com',
            'password' => 'Bookshop9!password',
            'password_confirmation' => 'Bookshop9!password',
        ])->assertSessionHasErrors('email');
    }

    public function test_user_can_sign_in_and_sign_out(): void
    {
        $user = User::factory()->create(['password' => 'bookshop-password']);

        $this->post(route('login'), [
            'email' => strtoupper($user->email),
            'password' => 'bookshop-password',
            'remember' => '1',
        ])->assertRedirect(route('customer.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->get(route('home'))->assertRedirect(route('customer.dashboard'));

        $this->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        User::factory()->create(['password' => 'bookshop-password']);

        $this->from(route('login'))
            ->post(route('login'), [
                'email' => 'reader@example.com',
                'password' => 'incorrect-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

}
