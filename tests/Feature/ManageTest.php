<?php

use Whitecube\LaravelCookieConsent\Cookie;
use Whitecube\LaravelCookieConsent\Facades\Cookies;
use Illuminate\Support\Facades\Route;

it('renders a separate management modal with the saved category choices', function() {
    Route::get('/cookie-policy', fn () => 'Policy')->name('cookie.policy');
    config(['cookieconsent.policy' => 'cookie.policy']);

    Cookies::optional()->cookie(function (Cookie $cookie) {
        $cookie->name('tracking')->duration(60)->description('Tracks page visits.');
    });

    $preferences = json_encode([
        'consent_at' => time(),
        'tracking' => true,
    ]);

    $response = $this->withCredentials()
        ->withUnencryptedCookie(config('cookieconsent.cookie.name'), $preferences)
        ->postJson(route('cookieconsent.manage'));

    $response->assertOk()->assertJsonStructure(['modal']);

    $modal = $response->json('modal');

    expect($modal)
        ->toContain('id="cookies-policy-manage"')
        ->toContain('class="cookies__title"')
        ->toContain('cookiesBtn__link')
        ->toContain('href="' . route('cookie.policy') . '"')
        ->toContain('Tracks page visits.')
        ->toContain('id="cookies-policy-manage-toggle-1" role="switch" aria-label="Optional cookies" checked');
});

it('expires cookies when a saved category is turned off in management', function() {
    Cookies::optional()->cookie(function (Cookie $cookie) {
        $cookie->name('tracking')->duration(60)->withdrawCookies('_tracking');
    });

    $preferences = json_encode([
        'consent_at' => time(),
        'tracking' => true,
    ]);

    $response = $this->withCredentials()
        ->withUnencryptedCookie(config('cookieconsent.cookie.name'), $preferences)
        ->postJson(route('cookieconsent.accept.configuration'), ['categories' => []]);

    $response->assertOk();

    $expiredCookies = array_values(array_filter(
        $response->headers->getCookies(),
        fn ($cookie) => $cookie->getName() === '_tracking',
    ));

    expect(count($expiredCookies))->toBe(1)
        ->and($expiredCookies[0]->isCleared())->toBeTrue();
});

it('renders the manage button as a distinct action from reset', function() {
    $button = Cookies::renderButton('manage');

    expect($button)
        ->toContain(route('cookieconsent.manage'))
        ->toContain('data-cookie-action="manage"')
        ->not->toContain(route('cookieconsent.reset'));
});
