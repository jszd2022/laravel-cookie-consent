<?php

use Whitecube\LaravelCookieConsent\Consent;
use Whitecube\LaravelCookieConsent\Cookie;
use Whitecube\LaravelCookieConsent\Facades\Cookies;

it('runs withdrawal callbacks and expires their cookies when resetting consent', function() {
    $callbackWasCalled = false;

    Cookies::optional()->cookie(function (Cookie $cookie) {
        $cookie->name('tracker')->duration(60)->withdrawCookies(['_tracker']);
    });

    Cookies::optional()->cookie(function (Cookie $cookie) use (&$callbackWasCalled) {
        $cookie->name('custom')->duration(60)->withdrawn(function (Consent $consent) use (&$callbackWasCalled) {
            $callbackWasCalled = true;
            $consent->forgetCookie('_custom_tracker');
        });
    });

    $response = $this->postJson(route('cookieconsent.reset'));

    $response->assertOk();

    expect($callbackWasCalled)->toBeTrue();

    $cookies = collect($response->headers->getCookies())
        ->keyBy(fn ($cookie) => $cookie->getName());

    expect($cookies->get('_tracker')?->isCleared())->toBeTrue()
        ->and($cookies->get('_custom_tracker')?->isCleared())->toBeTrue()
        ->and($cookies->get(config('cookieconsent.cookie.name'))?->isCleared())->toBeTrue();
});