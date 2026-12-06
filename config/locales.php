<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Supported Locales
    |--------------------------------------------------------------------------
    |
    | Each locale has a native label, text direction and Open Graph locale.
    | The default locale is used for x-default hreflang links and redirects.
    |
    */
    'default' => 'fr',

    'supported' => [
        'fr' => [
            'label' => 'Français',
            'short' => 'FR',
            'dir' => 'ltr',
            'hreflang' => 'fr',
            'og_locale' => 'fr_FR',
        ],
        'en' => [
            'label' => 'English',
            'short' => 'EN',
            'dir' => 'ltr',
            'hreflang' => 'en',
            'og_locale' => 'en_US',
        ],
        'ar' => [
            'label' => 'العربية',
            'short' => 'AR',
            'dir' => 'rtl',
            'hreflang' => 'ar',
            'og_locale' => 'ar_MA',
        ],
        'es' => [
            'label' => 'Español',
            'short' => 'ES',
            'dir' => 'ltr',
            'hreflang' => 'es',
            'og_locale' => 'es_ES',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Localized URL segments
    |--------------------------------------------------------------------------
    |
    | Keeping translated slugs in every language improves SEO and readability.
    | Arabic uses Latin transliterations to keep URLs short and shareable.
    |
    */
    'paths' => [
        'products' => [
            'fr' => 'produits',
            'en' => 'products',
            'ar' => 'products',
            'es' => 'productos',
        ],
        'use_cases' => [
            'fr' => 'exemples-utilisation',
            'en' => 'use-cases',
            'ar' => 'use-cases',
            'es' => 'casos-de-uso',
        ],
        'app' => [
            'fr' => 'application-shelly',
            'en' => 'shelly-app',
            'ar' => 'shelly-app',
            'es' => 'app-shelly',
        ],
        'quote' => [
            'fr' => 'demande-de-devis',
            'en' => 'request-a-quote',
            'ar' => 'request-a-quote',
            'es' => 'solicitar-presupuesto',
        ],
        'contact' => [
            'fr' => 'contact',
            'en' => 'contact',
            'ar' => 'contact',
            'es' => 'contacto',
        ],
    ],
];
