<?php

namespace Tests\Feature;

use App\Auth\JwtService;
use App\Auth\UserDirectory;
use Tests\TestCase;

class AuthTest extends TestCase
{
    private FakeUserDirectory $users;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->users = new FakeUserDirectory;
        $this->app->instance(UserDirectory::class, $this->users);
    }

    public function test_register_and_login_pages_load_and_trial_buttons_link_to_register(): void
    {
        $this->get('/register')->assertOk()->assertSee('Start your')->assertSee('Create your account');
        $this->get('/login')->assertOk()->assertSee('Welcome');
        $this->get('/')->assertSee(route('register'), false)->assertSee(route('login'), false);
    }

    public function test_dashboard_requires_a_valid_jwt(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->withUnencryptedCookie('mv_token', 'not-a-jwt')->get('/dashboard')->assertRedirect('/login');
    }

    public function test_register_issues_jwt_cookie_and_opens_dashboard(): void
    {
        $response = $this->post('/register', [
            'full_name' => 'Jane Cooper',
            'email' => 'jane@example.com',
            'company' => 'Acme',
            'password' => 'Secret123',
            'password_confirmation' => 'Secret123',
            'terms' => '1',
        ]);

        $response->assertRedirect('/dashboard')->assertCookie('mv_token', null, false);
        $this->assertSame('Secret123', $this->users->accounts['jane@example.com']['password']);

        $token = $response->getCookie('mv_token', false)->getValue();
        $this->assertSame('1', app(JwtService::class)->verify($token)['sub']);

        $this->withUnencryptedCookie('mv_token', $token)->get('/dashboard')->assertOk()->assertSee('Jane Cooper')->assertSee('jane@example.com');
    }

    public function test_register_rejects_weak_password_and_duplicate_email(): void
    {
        $this->post('/register', ['full_name' => 'A', 'email' => 'a@example.com', 'password' => 'short', 'password_confirmation' => 'short', 'terms' => '1'])
            ->assertSessionHasErrors('password');

        $this->users->accounts['taken@example.com'] = ['id' => 9, 'name' => 'T', 'company' => null, 'password' => 'Secret123'];
        $this->post('/register', ['full_name' => 'B', 'email' => 'taken@example.com', 'password' => 'Secret123', 'password_confirmation' => 'Secret123', 'terms' => '1'])
            ->assertSessionHasErrors('email');
    }

    public function test_login_success_and_failure(): void
    {
        $this->users->accounts['jane@example.com'] = ['id' => 7, 'name' => 'Jane', 'company' => null, 'password' => 'Secret123'];

        $this->post('/login', ['email' => 'jane@example.com', 'password' => 'wrong'])->assertSessionHasErrors('email')->assertCookieMissing('mv_token');

        $this->post('/login', ['email' => 'jane@example.com', 'password' => 'Secret123'])
            ->assertRedirect('/dashboard')->assertCookie('mv_token', null, false);
    }

    public function test_logout_clears_cookie(): void
    {
        $token = app(JwtService::class)->issue(1, 'Jane');

        $this->withUnencryptedCookie('mv_token', $token)->post('/logout')->assertRedirect('/login')->assertCookieExpired('mv_token');
    }
}

class FakeUserDirectory implements UserDirectory
{
    public array $accounts = [];

    public function register(string $fullName, string $email, ?string $company, string $password): array
    {
        if (isset($this->accounts[$email])) {
            return ['status' => 'EMAIL_TAKEN', 'user_id' => null];
        }
        $id = count($this->accounts) + 1;
        $this->accounts[$email] = ['id' => $id, 'name' => $fullName, 'company' => $company, 'password' => $password];

        return ['status' => 'OK', 'user_id' => $id];
    }

    public function login(string $email, string $password): array
    {
        $a = $this->accounts[$email] ?? null;

        return $a && $a['password'] === $password
            ? ['status' => 'OK', 'user_id' => $a['id'], 'full_name' => $a['name']]
            : ['status' => 'INVALID', 'user_id' => null, 'full_name' => null];
    }

    public function find(int $userId): ?array
    {
        foreach ($this->accounts as $email => $a) {
            if ($a['id'] === $userId) {
                return ['full_name' => $a['name'], 'email' => $email, 'company' => $a['company'], 'created' => '11 Dec 2026'];
            }
        }

        return null;
    }
}
