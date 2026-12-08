<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_customer_registration_creates_active_account_and_signs_in(): void
    {
        $this->post('/register', [
            'full_name' => 'سارة أحمد',
            'email' => 'sara@example.com',
            'phone' => '01099887766',
            'account_type' => 'customer',
            'password' => 'Sara@2026x',
            'password_confirmation' => 'Sara@2026x',
        ])->assertRedirect(route('profile.edit'));

        $this->assertAuthenticated();
        $user = User::where('email', 'sara@example.com')->firstOrFail();
        $this->assertSame('active', $user->account_status);
        $this->assertTrue($user->hasRole('customer'));
        $this->assertStringStartsWith('$2y$', $user->password_hash);
    }

    public function test_provider_registration_is_pending_until_admin_approves(): void
    {
        $this->post('/register', [
            'full_name' => 'خالد محمود',
            'email' => 'khaled@example.com',
            'phone' => '01188776655',
            'account_type' => 'workshop',
            'business_name' => 'ورشة الخالد',
            'area' => 'طلخا',
            'password' => 'Khaled@2026',
            'password_confirmation' => 'Khaled@2026',
        ])->assertRedirect(route('login'));

        $this->assertGuest();
        $user = User::where('email', 'khaled@example.com')->firstOrFail();
        $this->assertSame('pending', $user->account_status);
        $this->assertSame('workshop', $user->provider->provider_type);

        $this->post('/login', ['email' => 'khaled@example.com', 'password' => 'Khaled@2026'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_customer_can_log_in_and_sees_name_in_header(): void
    {
        $this->post('/login', ['email' => 'ahmed@anqezny.local', 'password' => 'Anqezny@2026'])
            ->assertRedirect(route('profile.edit'));

        $this->assertAuthenticated();
        $this->get('/profile')->assertOk()->assertSee('أحمد محمد');
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->post('/login', ['email' => 'ahmed@anqezny.local', 'password' => 'wrong-password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_lands_on_admin_dashboard_and_logout_works(): void
    {
        $this->post('/login', ['email' => 'admin@anqezny.local', 'password' => 'Anqezny@2026'])
            ->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')->assertOk()->assertSee('لوحة الإدارة');
        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_role_gates_block_other_account_types(): void
    {
        $customer = User::where('email', 'ahmed@anqezny.local')->firstOrFail();
        $this->actingAs($customer)->get('/admin')->assertForbidden();
        $this->actingAs($customer)->get('/provider')->assertForbidden();
        $this->actingAs($customer)->get('/profile')->assertOk();

        $admin = User::where('email', 'admin@anqezny.local')->firstOrFail();
        $this->actingAs($admin)->get('/provider')->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_for_protected_pages(): void
    {
        $this->get('/profile')->assertRedirect(route('login'));
        $this->get('/my-bookings')->assertRedirect(route('login'));
    }
}
