<?php

use Illuminate\Support\Facades\Route;

if (! function_exists('supported_locales')) {
    /**
     * @return array<string, array<string, string>>
     */
    function supported_locales(): array
    {
        return config('locales.supported', []);
    }
}

if (! function_exists('default_locale')) {
    function default_locale(): string
    {
        return config('locales.default', 'fr');
    }
}

if (! function_exists('locale_meta')) {
    /**
     * @return array<string, string>
     */
    function locale_meta(?string $locale = null): array
    {
        $locale ??= app()->getLocale();

        return config('locales.supported.'.$locale, config('locales.supported.'.default_locale(), []));
    }
}

if (! function_exists('locale_direction')) {
    function locale_direction(?string $locale = null): string
    {
        return locale_meta($locale)['dir'] ?? 'ltr';
    }
}

if (! function_exists('lroute')) {
    /**
     * Generate a URL for a named route in the active locale.
     *
     * @param  array<string, mixed>  $parameters
     */
    function lroute(string $name, array $parameters = [], ?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return route($locale.'.'.$name, $parameters);
    }
}

if (! function_exists('page_route_name')) {
    /**
     * Strip the locale prefix from the current route name.
     */
    function page_route_name(?string $routeName = null): string
    {
        $routeName ??= Route::currentRouteName() ?? default_locale().'.home';

        return str_contains($routeName, '.')
            ? substr($routeName, strpos($routeName, '.') + 1)
            : $routeName;
    }
}

if (! function_exists('page_alternates')) {
    /**
     * Build every localized URL for the current page. Used for hreflang tags.
     *
     * @param  array<string, mixed>  $parameters
     * @return array<string, string>
     */
    function page_alternates(?string $page = null, array $parameters = []): array
    {
        $page ??= page_route_name();
        $alternates = [];

        foreach (array_keys(supported_locales()) as $locale) {
            $alternates[$locale] = route($locale.'.'.$page, $parameters);
        }

        return $alternates;
    }
}
