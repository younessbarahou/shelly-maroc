@php
    $currentLocale = app()->getLocale();
    $currentInfo = locale_meta($currentLocale);
    $navItems = [
        'home' => 'home',
        'products' => 'products',
        'use_cases' => 'use_cases',
        'app' => 'app',
        'contact' => 'contact',
    ];
@endphp
<header class="site-header" id="site-header">
    <div class="topbar">
        <div class="container topbar-inner">
            <p class="topbar-note">
                <span class="dot" aria-hidden="true"></span>
                {{ __('site.common.response_time') }}
                <span class="topbar-separator" aria-hidden="true">·</span>
                <a href="tel:{{ config('company.phone_href') }}">{{ config('company.phone') }}</a>
            </p>
            <div class="topbar-actions">
                <a class="topbar-link" href="{{ lroute('quote') }}">{{ __('site.nav.quote') }}</a>
                @include('partials.language-switcher', ['alternates' => $alternates])
            </div>
        </div>
    </div>

    <div class="nav-wrap">
        <div class="container nav-inner">
            <a class="brand" href="{{ lroute('home') }}" aria-label="{{ config('app.name') }} — {{ __('site.nav.home') }}">
                <span class="brand-word">shelly<span class="brand-dot">.</span></span>
                <span class="brand-country">Maroc</span>
            </a>

            <nav class="main-nav" aria-label="{{ __('site.common.menu') }}">
                @foreach ($navItems as $item => $label)
                    <a href="{{ lroute($item) }}"
                       @class(['is-active' => $page === $item])
                       @if ($page === $item) aria-current="page" @endif>
                        {{ __('site.nav.'.$label) }}
                    </a>
                @endforeach
            </nav>

            <div class="nav-actions">
                <a class="nav-phone" href="tel:{{ config('company.phone_href') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6.6 3.5h2.2l1.4 3.6-1.8 1.4a12 12 0 0 0 5.1 5.1l1.4-1.8 3.6 1.4v2.2a2.6 2.6 0 0 1-2.8 2.6A15.7 15.7 0 0 1 4 6.3a2.6 2.6 0 0 1 2.6-2.8z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
                    <span>{{ __('site.common.call') }}</span>
                </a>
                <a class="button button-primary nav-cta" href="{{ lroute('quote') }}">{{ __('site.nav.cta') }}</a>
                <button class="menu-toggle" type="button" aria-label="{{ __('site.common.menu') }}" aria-expanded="false" aria-controls="mobile-nav">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 7h16M4 12h16M4 17h16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </button>
            </div>
        </div>
    </div>

    <div class="mobile-nav" id="mobile-nav" hidden>
        <nav aria-label="{{ __('site.common.menu') }}">
            @foreach ($navItems as $item => $label)
                <a href="{{ lroute($item) }}"
                   @class(['is-active' => $page === $item])
                   @if ($page === $item) aria-current="page" @endif>
                    {{ __('site.nav.'.$label) }}
                    <span aria-hidden="true">→</span>
                </a>
            @endforeach
        </nav>
        <div class="mobile-nav-footer">
            <p class="mobile-lang-label">{{ __('site.common.language') }}</p>
            <div class="mobile-langs">
                @foreach (supported_locales() as $code => $info)
                    <a href="{{ $alternates[$code] }}" hreflang="{{ $info['hreflang'] }}" lang="{{ $code }}" @if ($code === $currentLocale) aria-current="true" @endif>
                        {{ $info['short'] }}
                    </a>
                @endforeach
            </div>
            <a class="button button-primary" href="{{ lroute('quote') }}">{{ __('site.nav.cta') }}</a>
        </div>
    </div>
</header>
