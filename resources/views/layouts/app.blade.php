@php
    use Illuminate\Support\Facades\View;

    $locale = app()->getLocale();
    $localeInfo = locale_meta($locale);
    $page = page_route_name();
    $routeParameters = isset($product) && $product instanceof \App\Models\Product ? [$product] : [];
    $alternates = page_alternates($page, $routeParameters);
    $activePage = $page === 'product' ? 'products' : $page;
    $seoTitle = trim(View::getSection('title')) ?: __('site.meta.'.$page.'.title');
    $seoDescription = trim(View::getSection('description')) ?: __('site.meta.'.$page.'.description');
    $seoImage = trim(View::getSection('og_image')) ?: 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=80';
    $canonical = url()->current();
    $organisation = [
        '@type' => 'Organization',
        '@id' => url('/').'#organization',
        'name' => config('app.name'),
        'url' => lroute('home'),
        'logo' => asset('favicon.svg'),
        'email' => config('company.email'),
        'telephone' => config('company.phone'),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => config('company.address.street'),
            'addressLocality' => config('company.address.city'),
            'addressCountry' => config('company.address.country_code'),
        ],
        'areaServed' => 'MA',
    ];
    $website = [
        '@type' => 'WebSite',
        '@id' => url('/').'#website',
        'url' => url('/'),
        'name' => config('app.name'),
        'inLanguage' => $localeInfo['hreflang'],
        'publisher' => ['@id' => url('/').'#organization'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ $localeInfo['hreflang'] }}" dir="{{ $localeInfo['dir'] }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0878c9">
    <meta name="color-scheme" content="light">

    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <link rel="canonical" href="{{ $canonical }}">

    @foreach ($alternates as $alternateLocale => $alternateUrl)
        <link rel="alternate" hreflang="{{ supported_locales()[$alternateLocale]['hreflang'] }}" href="{{ $alternateUrl }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ $alternates[default_locale()] }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:locale" content="{{ $localeInfo['og_locale'] }}">
    @foreach ($alternates as $alternateLocale => $alternateUrl)
        @if ($alternateLocale !== $locale)
            <meta property="og:locale:alternate" content="{{ supported_locales()[$alternateLocale]['og_locale'] }}">
        @endif
    @endforeach

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://images.unsplash.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}">

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [$organisation, $website],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    @stack('head')
</head>
<body class="locale-{{ $locale }}">
    <a class="skip-link" href="#main-content">{{ __('site.common.skip') }}</a>

    @include('partials.header', ['alternates' => $alternates, 'page' => $activePage])

    <main id="main-content">
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="{{ asset('assets/js/site.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
