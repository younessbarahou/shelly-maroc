@extends('layouts.app')

@section('content')
    <x-breadcrumbs :items="[['label' => __('site.nav.app')]]" />

    <section class="page-hero app-hero">
        <div class="container page-hero-inner app-hero-inner">
            <div class="page-hero-copy">
                <p class="eyebrow">{{ __('site.app.eyebrow') }}</p>
                <h1>{{ __('site.app.title') }}</h1>
                <p class="page-hero-text">{{ __('site.app.text') }}</p>
                <div class="store-buttons">
                    <a class="store-button" href="https://apps.apple.com/app/shelly-smart-control/id1222799597" target="_blank" rel="noopener noreferrer">
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M16.7 12.9c0-2.4 2-3.6 2.1-3.7-1.1-1.7-2.9-1.9-3.5-1.9-1.5-.2-2.9.9-3.6.9-.8 0-1.9-.9-3.1-.9-1.6 0-3.1.9-3.9 2.4-1.7 2.9-.4 7.2 1.2 9.6.8 1.2 1.7 2.5 3 2.4 1.2-.1 1.6-.8 3.1-.8 1.5 0 1.9.8 3.1.8 1.3 0 2.1-1.2 2.9-2.4.9-1.4 1.3-2.8 1.3-2.9-.1 0-2.6-1-2.6-3.5zM14.4 5.3c.7-.8 1.1-1.9 1-3-1 0-2.1.7-2.8 1.5-.6.7-1.2 1.9-1 3 1.1.1 2.1-.6 2.8-1.5z" fill="currentColor"/></svg>
                        <span>
                            <small>Download on the</small>
                            <strong>App Store</strong>
                        </span>
                    </a>
                    <a class="store-button" href="https://play.google.com/store/apps/details?id=cloud.shelly.shellyapp" target="_blank" rel="noopener noreferrer">
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 3.1v17.8c0 .5.5.8.9.5l10.5-8.1c.3-.2.3-.6 0-.9L4.9 2.6c-.4-.3-.9 0-.9.5z" fill="currentColor" opacity=".75"/><path d="M15.4 11.6l3.3-1.8c.5-.3.5-1 0-1.3l-3.3-1.8-3.1 2.4 3.1 2.5z" fill="currentColor"/></svg>
                        <span>
                            <small>Get it on</small>
                            <strong>Google Play</strong>
                        </span>
                    </a>
                </div>
                <p class="store-note">{{ __('site.app.download.qr') }}</p>
            </div>

            <div class="app-visual app-visual-large" aria-hidden="true">
                <div class="phone">
                    <div class="phone-notch"></div>
                    <div class="phone-screen">
                        <div class="phone-head">
                            <span>{{ __('site.nav.app') }}</span>
                            <span class="phone-avatar">S</span>
                        </div>
                        <div class="phone-hero">
                            <span>{{ __('site.app.features.energy.title') }}</span>
                            <strong>1.24 kWh</strong>
                            <div class="phone-bars"><i></i><i></i><i></i><i></i><i></i><i></i></div>
                        </div>
                        <div class="phone-row is-on"><span></span><b>{{ __('site.app.features.control.title') }}</b><i class="toggle"></i></div>
                        <div class="phone-row is-on"><span></span><b>{{ __('site.app.features.scenes.title') }}</b><i class="toggle"></i></div>
                        <div class="phone-row"><span></span><b>{{ __('site.app.features.notifications.title') }}</b><i class="toggle"></i></div>
                        <div class="phone-row is-on"><span></span><b>{{ __('site.app.features.privacy.title') }}</b><i class="toggle"></i></div>
                    </div>
                </div>
                <div class="app-orbit app-orbit-one"></div>
                <div class="app-orbit app-orbit-two"></div>
            </div>
        </div>
    </section>

    <section class="section section-muted">
        <div class="container">
            <div class="section-head section-head-center">
                <div>
                    <p class="eyebrow">{{ __('site.app.eyebrow') }}</p>
                    <h2>{{ __('site.app.features_title') }}</h2>
                </div>
            </div>

            <div class="feature-grid">
                @foreach (['control', 'scenes', 'energy', 'notifications', 'voice', 'privacy'] as $feature)
                    <article class="feature-card reveal">
                        <span class="feature-icon" aria-hidden="true">
                            @switch($feature)
                                @case('control')
                                    <svg viewBox="0 0 32 32" focusable="false"><rect x="6" y="5" width="20" height="22" rx="4" fill="none" stroke="currentColor" stroke-width="2"/><path d="M11 11h10M11 16h6M11 21h8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                                    @break
                                @case('scenes')
                                    <svg viewBox="0 0 32 32" focusable="false"><circle cx="16" cy="16" r="5" fill="none" stroke="currentColor" stroke-width="2"/><path d="M16 3v4M16 25v4M3 16h4M25 16h4M6.8 6.8l2.8 2.8M22.4 22.4l2.8 2.8M25.2 6.8l-2.8 2.8M9.6 22.4l-2.8 2.8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                                    @break
                                @case('energy')
                                    <svg viewBox="0 0 32 32" focusable="false"><path d="M18 3L7 18h7l-2 11 14-17h-8V3z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                                    @break
                                @case('notifications')
                                    <svg viewBox="0 0 32 32" focusable="false"><path d="M16 5a7 7 0 0 1 7 7v5l3 4H6l3-4v-5a7 7 0 0 1 7-7z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M13 26a3 3 0 0 0 6 0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                                    @break
                                @case('voice')
                                    <svg viewBox="0 0 32 32" focusable="false"><rect x="12" y="4" width="8" height="15" rx="4" fill="none" stroke="currentColor" stroke-width="2"/><path d="M8 15a8 8 0 0 0 16 0M16 23v5M12 28h8" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                                    @break
                                @default
                                    <svg viewBox="0 0 32 32" focusable="false"><path d="M16 3l10 4v8c0 7-4.5 11.5-10 14-5.5-2.5-10-7-10-14V7l10-4z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><rect x="12" y="14" width="8" height="7" rx="1.5" fill="none" stroke="currentColor" stroke-width="2"/><path d="M13.5 14v-2a2.5 2.5 0 0 1 5 0v2" fill="none" stroke="currentColor" stroke-width="2"/></svg>
                            @endswitch
                        </span>
                        <h3>{{ __('site.app.features.'.$feature.'.title') }}</h3>
                        <p>{{ __('site.app.features.'.$feature.'.text') }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <p class="eyebrow">{{ __('site.app.eyebrow') }}</p>
                    <h2>{{ __('site.app.steps_title') }}</h2>
                </div>
            </div>

            <ol class="steps">
                @foreach (['download', 'pair', 'automate'] as $index => $step)
                    <li class="step reveal">
                        <span class="step-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3>{{ __('site.app.steps.'.$step.'.title') }}</h3>
                        <p>{{ __('site.app.steps.'.$step.'.text') }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="compat-strip">
        <div class="container compat-inner">
            <div>
                <p class="eyebrow eyebrow-light">{{ __('site.home.compat.eyebrow') }}</p>
                <h2>{{ __('site.app.compatibility_title') }}</h2>
                <p>{{ __('site.app.compatibility_text') }}</p>
            </div>
            <ul class="compat-logos" aria-label="{{ __('site.app.compatibility_title') }}">
                <li>Alexa</li>
                <li>Google Home</li>
                <li>Apple Home</li>
                <li>SmartThings</li>
                <li>Matter</li>
            </ul>
        </div>
    </section>

    <section class="section section-muted">
        <div class="container faq-layout">
            <div class="faq-intro">
                <p class="eyebrow">{{ __('site.app.eyebrow') }}</p>
                <h2>{{ __('site.app.faq_title') }}</h2>
            </div>
            <div class="faq-list">
                @foreach (['free', 'offline', 'voice', 'data'] as $faq)
                    <details class="faq-item">
                        <summary>{{ __('site.app.faq.'.$faq.'.q') }}</summary>
                        <p>{{ __('site.app.faq.'.$faq.'.a') }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container cta-panel">
            <div class="cta-copy">
                <h2>{{ __('site.app.cta.title') }}</h2>
                <p>{{ __('site.app.cta.text') }}</p>
                <div class="cta-actions">
                    <a class="button button-light" href="{{ lroute('products') }}">{{ __('site.app.cta.button') }} <span aria-hidden="true">→</span></a>
                    <a class="button button-outline" href="{{ lroute('quote') }}">{{ __('site.common.request_quote') }}</a>
                </div>
            </div>
            <div class="cta-art" aria-hidden="true">
                <span class="cta-ring"></span>
                <span class="cta-ring cta-ring-two"></span>
                <span class="cta-mark">shelly<span>.</span></span>
            </div>
        </div>
    </section>
@endsection

@push('head')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'SoftwareApplication',
            'name' => 'Shelly',
            'operatingSystem' => 'iOS, Android',
            'applicationCategory' => 'UtilitiesApplication',
            'description' => __('site.meta.app.description'),
            'url' => url()->current(),
            'inLanguage' => locale_meta()['hreflang'],
            'offers' => [
                '@type' => 'Offer',
                'price' => '0',
                'priceCurrency' => 'USD',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect(['free', 'offline', 'voice', 'data'])->map(fn (string $faq): array => [
                '@type' => 'Question',
                'name' => __('site.app.faq.'.$faq.'.q'),
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => __('site.app.faq.'.$faq.'.a'),
                ],
            ])->all(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush
