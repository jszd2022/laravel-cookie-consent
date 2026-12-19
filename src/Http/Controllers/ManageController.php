<?php

namespace Whitecube\LaravelCookieConsent\Http\Controllers;

use Illuminate\Http\Request;
use Whitecube\LaravelCookieConsent\CookiesManager;

class ManageController
{
    public function __invoke(Request $request, CookiesManager $cookies)
    {
        if (! $request->expectsJson()) {
            return redirect()->back();
        }

        return response()->json([
            'status' => 'ok',
            'modal' => $cookies->getManageMarkup(),
        ]);
    }
}
