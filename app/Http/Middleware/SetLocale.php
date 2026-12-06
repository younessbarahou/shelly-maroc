<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Apply the locale resolved from the URL prefix to the whole request.
     */
    public function handle(Request $request, Closure $next, ?string $locale = null): Response
    {
        $locale ??= $request->segment(1);

        if (! array_key_exists($locale, config('locales.supported', []))) {
            $locale = config('locales.default', 'fr');
        }

        app()->setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
