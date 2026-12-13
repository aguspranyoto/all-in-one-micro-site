<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use App\Rules\NotReservedSlug;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Mockery;
use Tests\TestCase;

class GoogleAuthAndRoutingTest extends TestCase
{
    use RefreshDatabase;

    public function test_google_oauth_callback_creates_and_authenticates_new_user(): void
    {
        $socialUser = Mockery::mock(SocialiteUser::class);
        $socialUser->shouldReceive('getId')->andReturn('google-uid-12345');
        $socialUser->shouldReceive('getEmail')->andReturn('andi@example.com');
        $socialUser->shouldReceive('getName')->andReturn('Andi Wijaya');
        $socialUser->shouldReceive('getAvatar')->andReturn('https://lh3.googleusercontent.com/a/avatar');
        $socialUser->user = ['email_verified' => true];

        Socialite::shouldReceive('driver')->with('google')->andReturnSelf();
        Socialite::shouldReceive('user')->andReturn($socialUser);

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'andi@example.com',
            'google_id' => 'google-uid-12345',
            'role' => UserRole::USER->value,
        ]);
    }

    public function test_google_oauth_links_existing_account_and_blocks_suspended_user(): void
    {
        $suspended = User::factory()->create([
            'email' => 'blocked@example.com',
            'is_suspended' => true,
        ]);

        $socialUser = Mockery::mock(SocialiteUser::class);
        $socialUser->shouldReceive('getId')->andReturn('google-uid-blocked');
        $socialUser->shouldReceive('getEmail')->andReturn($suspended->email);
        $socialUser->shouldReceive('getName')->andReturn('Blocked User');
        $socialUser->shouldReceive('getAvatar')->andReturn(null);
        $socialUser->user = ['email_verified' => true];

        Socialite::shouldReceive('driver')->with('google')->andReturnSelf();
        Socialite::shouldReceive('user')->andReturn($socialUser);

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_reserved_slugs_and_invalid_formats_are_rejected(): void
    {
        foreach (['admin', 'dashboard', 'login', 'register', 'pricing', 'templates', 'sitemap', 'slira', 'api', 'a', 'bad--slug', 'bad.php', '-leading'] as $bad) {
            $validator = Validator::make(['slug' => $bad], ['slug' => [new NotReservedSlug]]);
            $this->assertTrue($validator->fails(), "Expected slug '{$bad}' to be rejected.");
        }

        foreach (['budi-toyota', 'kopi-senja-2026', 'masjid-al-ikhlas'] as $good) {
            $validator = Validator::make(['slug' => $good], ['slug' => [new NotReservedSlug]]);
            $this->assertFalse($validator->fails(), "Expected slug '{$good}' to pass validation.");
        }
    }

    public function test_static_system_routes_never_collide_with_wildcard_slug(): void
    {
        $this->get('/')->assertOk()->assertSee('slira.id');
        $this->get('/pricing')->assertOk()->assertSee('Pay-Per-Event');
        $this->get('/templates')->assertOk()->assertSee('Katalog Template');
        $this->get('/terms')->assertOk();
        $this->get('/privacy')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/non-existent-slug-xyz')->assertNotFound();
    }
}
