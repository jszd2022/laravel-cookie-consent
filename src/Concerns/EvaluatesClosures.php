<?php

namespace Whitecube\LaravelCookieConsent\Concerns;

use Closure;

trait EvaluatesClosures {
    protected function evaluate(mixed $value, array $namedInjections = [])
    {
        if (! $value instanceof Closure) {
            return $value;
        }

        return app()->call($value, $namedInjections);
    }
}