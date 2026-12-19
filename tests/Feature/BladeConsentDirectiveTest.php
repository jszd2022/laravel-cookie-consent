<?php

use Illuminate\Support\Facades\Blade;
use Whitecube\LaravelCookieConsent\Facades\Cookies;

it('renders content when consent has been given', function() {
    Cookies::shouldReceive('hasConsentFor')->with('analytics')->once()->andReturn(true);

    expect(trim(Blade::render('@hasConsentFor("analytics")consented
@else
no consent
@endhasConsentFor
{{-- cache-buster --}}', [], true)))
        ->toBe('consented');
});

it('renders the else branch when consent has not been given', function() {
    Cookies::shouldReceive('hasConsentFor')->with('analytics')->once()->andReturn(false);

    expect(trim(Blade::render('@hasConsentFor("analytics")consented
@else
no consent
@endhasConsentFor
{{-- cache-buster --}}', [], true)))
        ->toBe('no consent');
});

it('supports the inverse consent condition', function() {
    Cookies::shouldReceive('hasConsentFor')->with('analytics')->once()->andReturn(false);

    expect(trim(Blade::render('@unlesshasConsentFor("analytics")no consent
@endhasConsentFor
{{-- cache-buster --}}', [], true)))
        ->toBe('no consent');
});
