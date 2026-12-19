<?php

namespace Whitecube\LaravelCookieConsent\Concerns;

use Closure;
use Whitecube\LaravelCookieConsent\Consent;

trait HasWithdrawalCallback
{
    use EvaluatesClosures;

    /**
     * The callback that should be called when consent is revoked.
     */
    protected ?Closure $withdrawalCallback = null;
    protected array|null $cookiesToWithdraw = null;

    /**
     * Set the cookie's withdrawal callback.
     */
    public function withdrawn(Closure $callback): static
    {
        $this->withdrawalCallback = $callback;

        return $this;
    }

    /**
     * Set the cookies to withdraw when consent is revoked.
     */
    public function withdrawCookies(array|string $cookies, ?string $path = null, ?string $domain = null): static
    {
        $this->cookiesToWithdraw = is_array($cookies) ? $cookies : [$cookies];

        $this->withdrawalCallback = function (Consent $consent) use ($path, $domain) {
            $cookies = $this->cookiesToWithdraw ?? [];

            foreach ($cookies as $cookie) {
                $consent->forgetCookie($cookie, $path, $domain);
            }
        };

        return $this;
    }

    /**
     * Check if there is a defined withdrawal callback.
     */
    public function hasWithdrawalCallback(): bool
    {
        return !is_null($this->withdrawalCallback);
    }

    /**
     * Check if there is a defined withdrawal callback.
     */
    public function getWithdrawalResult(): Consent
    {
        $consent = new Consent($this);

        $this->evaluate($this->withdrawalCallback, ['consent' => $consent]);

        return $consent;
    }
}
