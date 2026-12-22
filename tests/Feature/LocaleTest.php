<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_dutch_is_the_default_locale(): void
    {
        $this->get(route('login'))->assertSee('<html lang="nl"', false);
    }

    public function test_locale_cookie_changes_the_locale(): void
    {
        $this->withUnencryptedCookie('locale', 'en')
            ->get(route('login'))
            ->assertSee('<html lang="en"', false);
    }

    public function test_unsupported_locale_is_ignored(): void
    {
        $this->withUnencryptedCookie('locale', '../en')
            ->get(route('login'))
            ->assertSee('<html lang="nl"', false);
    }

    public function test_login_errors_are_translated(): void
    {
        $this->post(route('login.store'), ['email' => 'nobody@example.com', 'password' => 'wrong'])
            ->assertSessionHasErrors(['email' => 'Deze combinatie van e-mailadres en wachtwoord is niet bekend.']);
    }

    public function test_lockout_message_follows_the_chosen_locale(): void
    {
        RateLimiter::increment(md5('login'.implode('|', ['nobody@example.com', '127.0.0.1'])), amount: 5);

        $this->withUnencryptedCookie('locale', 'en')
            ->post(route('login.store'), ['email' => 'nobody@example.com', 'password' => 'wrong'])
            ->assertSessionHasErrors('email');

        $this->assertStringContainsString('Too many login attempts', session('errors')->first('email'));
    }
}
