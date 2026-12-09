<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Notifications\ResetPasswordLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function makeUser(string $email = 'reset@sakancheck.test'): User
    {
        $user = User::create([
            'full_name' => 'أحمد محمد',
            'email' => $email,
            'phone' => '01012345678',
            'password_hash' => 'Anqezny@2026',
            'account_status' => 'active',
        ]);

        $user->roles()->attach(Role::where('role_code', 'customer')->value('id'));

        return $user;
    }

    private function configureMail(): void
    {
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => 'smtp.example.test',
            'mail.mailers.smtp.port' => 587,
        ]);
    }

    private function withoutMail(): void
    {
        config(['mail.default' => 'log']);
    }

    public function test_login_page_links_to_the_forgot_password_page(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee(route('password.request'), false);

        $this->get('/forgot-password')->assertOk()->assertSee('استعادة كلمة المرور');
    }

    public function test_unknown_email_is_reported_and_no_token_is_created(): void
    {
        $this->post('/forgot-password', ['email' => 'nobody@anqezny.local'])
            ->assertSessionHasErrors('email');

        $this->assertSame(0, DB::table('password_reset_tokens')->count());
    }

    public function test_configured_mail_sends_the_link_and_stores_only_a_hash(): void
    {
        $this->configureMail();
        Notification::fake();

        $user = $this->makeUser();
        $plainToken = null;

        $this->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status');

        Notification::assertSentOnDemand(
            ResetPasswordLink::class,
            function (ResetPasswordLink $notification, array $channels, object $notifiable) use ($user, &$plainToken) {
                $plainToken = basename(parse_url($notification->url, PHP_URL_PATH));

                return str_contains($notification->url, '/reset-password/')
                    && str_contains($notification->url, rawurlencode($user->email))
                    && ($notifiable->routes['mail'] ?? null) === $user->email;
            }
        );

        $row = DB::table('password_reset_tokens')->where('email', $user->email)->first();
        $this->assertNotNull($row);
        $this->assertNotEmpty($plainToken);
        $this->assertNotSame($plainToken, $row->token);
        $this->assertTrue(Hash::check($plainToken, $row->token));
    }

    public function test_without_mail_the_link_is_logged_and_never_shown_on_the_page(): void
    {
        $this->withoutMail();
        Notification::fake();
        Log::spy();

        $user = $this->makeUser();

        $this->post('/forgot-password', ['email' => $user->email])->assertSessionHasNoErrors();

        Notification::assertNothingSent();
        Log::shouldHaveReceived('warning')->withArgs(function (string $message, array $context) use ($user) {
            return ($context['email'] ?? null) === $user->email
                && str_contains($context['url'] ?? '', '/reset-password/');
        });

        $this->assertTrue(DB::table('password_reset_tokens')->where('email', $user->email)->exists());

        $this->post('/forgot-password', ['email' => $user->email])->assertSessionMissing('dev_link');
        $this->get('/forgot-password')->assertDontSee('/reset-password/', false);
    }

    public function test_local_environment_shows_the_link_on_the_page(): void
    {
        $this->withoutMail();
        Notification::fake();
        $this->app['env'] = 'local';
        // في بيئة local يُفعَّل فحص CSRF، وهو غير مطلوب داخل الاختبار.
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $user = $this->makeUser();

        $this->post('/forgot-password', ['email' => $user->email])->assertSessionHas('dev_link');
        $this->assertStringContainsString('/reset-password/', session('dev_link'));

        $this->get('/forgot-password')->assertOk()->assertSee('/reset-password/', false);
    }

    public function test_valid_token_changes_the_password_and_signs_in(): void
    {
        $user = $this->makeUser();
        $token = Password::broker()->createToken($user);

        $this->get('/reset-password/'.$token.'?email='.urlencode($user->email))
            ->assertOk()
            ->assertSee('تعيين كلمة مرور جديدة');

        $this->post('/reset-password', [
            'email' => $user->email,
            'token' => $token,
            'password' => 'NewAnqezny@2026',
            'password_confirmation' => 'NewAnqezny@2026',
        ])->assertRedirect('/login');

        $this->assertTrue(Hash::check('NewAnqezny@2026', $user->fresh()->password_hash));
        $this->assertFalse(Hash::check('Anqezny@2026', $user->fresh()->password_hash));
        $this->assertSame(0, DB::table('password_reset_tokens')->where('email', $user->email)->count());

        $this->post('/login', ['email' => $user->email, 'password' => 'NewAnqezny@2026']);
        $this->assertAuthenticated();
    }

    public function test_a_used_token_cannot_be_reused(): void
    {
        $user = $this->makeUser();
        $token = Password::broker()->createToken($user);

        $this->post('/reset-password', [
            'email' => $user->email,
            'token' => $token,
            'password' => 'NewAnqezny@2026',
            'password_confirmation' => 'NewAnqezny@2026',
        ])->assertRedirect('/login');

        $this->post('/reset-password', [
            'email' => $user->email,
            'token' => $token,
            'password' => 'Another@2026',
            'password_confirmation' => 'Another@2026',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('NewAnqezny@2026', $user->fresh()->password_hash));
    }

    public function test_an_expired_token_is_rejected(): void
    {
        $user = $this->makeUser();
        $token = Password::broker()->createToken($user);

        $this->travel(61)->minutes();

        $this->post('/reset-password', [
            'email' => $user->email,
            'token' => $token,
            'password' => 'NewAnqezny@2026',
            'password_confirmation' => 'NewAnqezny@2026',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('Anqezny@2026', $user->fresh()->password_hash));
    }

    public function test_a_wrong_token_is_rejected(): void
    {
        $user = $this->makeUser();
        Password::broker()->createToken($user);

        $this->post('/reset-password', [
            'email' => $user->email,
            'token' => str_repeat('a', 64),
            'password' => 'NewAnqezny@2026',
            'password_confirmation' => 'NewAnqezny@2026',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('Anqezny@2026', $user->fresh()->password_hash));
    }

    public function test_a_new_request_invalidates_the_previous_link(): void
    {
        $user = $this->makeUser();
        $first = Password::broker()->createToken($user);
        $second = Password::broker()->createToken($user);

        $this->post('/reset-password', [
            'email' => $user->email,
            'token' => $first,
            'password' => 'First@2026',
            'password_confirmation' => 'First@2026',
        ])->assertSessionHasErrors('email');

        $this->post('/reset-password', [
            'email' => $user->email,
            'token' => $second,
            'password' => 'Second@2026',
            'password_confirmation' => 'Second@2026',
        ])->assertRedirect('/login');

        $this->assertTrue(Hash::check('Second@2026', $user->fresh()->password_hash));
    }

    public function test_mismatched_confirmation_is_rejected(): void
    {
        $user = $this->makeUser();
        $token = Password::broker()->createToken($user);

        $this->post('/reset-password', [
            'email' => $user->email,
            'token' => $token,
            'password' => 'NewAnqezny@2026',
            'password_confirmation' => 'Different@2026',
        ])->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('Anqezny@2026', $user->fresh()->password_hash));
    }

    public function test_weak_new_password_is_rejected(): void
    {
        $user = $this->makeUser();
        $token = Password::broker()->createToken($user);

        $this->post('/reset-password', [
            'email' => $user->email,
            'token' => $token,
            'password' => 'weakpass',
            'password_confirmation' => 'weakpass',
        ])->assertSessionHasErrors('password');
    }
}
