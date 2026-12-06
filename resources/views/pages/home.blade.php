@extends('layouts.app')

@section('content')
    <section class="hero">
        <div class="hero-media" aria-hidden="true">
            <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1800&q=80"
                 alt=""
                 width="1800" height="1200" fetchpriority="high">
        </div>
        <div class="container hero-inner">
            <div class="hero-copy reveal">
                <p class="eyebrow eyebrow-light">{{ __('site.home.hero.eyebrow') }}</p>
                <h1>{!! __('site.home.hero.title') !!}</h1>
                <p class="hero-text">{{ __('site.home.hero.text') }}</p>
                <div class="hero-actions">
                    <a class="button button-light" href="{{ lroute('products') }}">{{ __('site.home.hero.primary') }} <span aria-hidden="true">→</span></a>
                    <a class="button button-outline" href="{{ lroute('quote') }}">{{ __('site.home.hero.secondary') }}</a>
                </div>
                <ul class="hero-pills">
                    <li>{{ __('site.home.hero.pill_1') }}</li>
                    <li>{{ __('site.home.hero.pill_2') }}</li>
                    <li>{{ __('site.home.hero.pill_3') }}</li>
                </ul>
            </div>

            @if ($featuredProducts->isNotEmpty())
                <div class="hero-device reveal" aria-hidden="true">
                    <div class="hero-device-top">
                        <span class="hero-device-dot"></span>
                        <span class="hero-device-dot"></span>
                        <span class="hero-device-dot"></span>
                    </div>
                    <x-product-icon :icon="$featuredProducts->first()->icon()" class="hero-device-icon" />
                    <p class="hero-device-name">{{ $featuredProducts->first()->name }}</p>
                    <p class="hero-device-price">
                        @if ($featuredProducts->first()->hasPrice())
                            {{ __('site.products.price_from') }} {{ $featuredProducts->first()->priceLabel() }} {{ __('site.common.currency') }}
                        @else
                            {{ __('site.products.details') }}
                        @endif
                    </p>
                    <div class="hero-device-bars">
                        <span style="--w: 74%"></span>
                        <span style="--w: 52%"></span>
                        <span style="--w: 88%"></span>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <section class="stats-strip" aria-label="{{ __('site.home.stats.products') }}">
        <div class="container stats-grid">
            <div class="stat">
                <strong>{{ $productCount }}</strong>
                <span>{{ __('site.home.stats.products') }}</span>
            </div>
            <div class="stat">
                <strong>5 000+</strong>
                <span>{{ __('site.home.stats.devices') }}</span>
            </div>
            <div class="stat">
                <strong>12</strong>
                <span>{{ __('site.home.stats.cities') }}</span>
            </div>
            <div class="stat">
                <strong>24 h</strong>
                <span>{{ __('site.home.stats.response') }}</span>
            </div>
        </div>
    </section>

    <section class="section section-muted">
        <div class="container">
            <div class="section-head">
                <div>
                    <p class="eyebrow">{{ __('site.home.featured.eyebrow') }}</p>
                    <h2>{{ __('site.home.featured.title') }}</h2>
                    <p class="section-text">{{ __('site.home.featured.text') }}</p>
                </div>
                <a class="text-link" href="{{ lroute('products') }}">{{ __('site.home.featured.cta') }} <span aria-hidden="true">→</span></a>
            </div>

            <div class="product-grid">
                @foreach ($featuredProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head section-head-center">
                <div>
                    <p class="eyebrow">{{ __('site.home.benefits.eyebrow') }}</p>
                    <h2>{{ __('site.home.benefits.title') }}</h2>
                    <p class="section-text">{{ __('site.home.benefits.text') }}</p>
                </div>
            </div>

            <div class="benefit-grid">
                <article class="benefit-card reveal">
                    <span class="benefit-icon" aria-hidden="true">
                        <svg viewBox="0 0 32 32" focusable="false"><path d="M5 12a16 16 0 0 1 22 0M9 16.5a10.5 10.5 0 0 1 14 0M13 21a5 5 0 0 1 6 0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="16" cy="25" r="2" fill="currentColor"/></svg>
                    </span>
                    <h3>{{ __('site.home.benefits.items.no_hub.title') }}</h3>
                    <p>{{ __('site.home.benefits.items.no_hub.text') }}</p>
                </article>
                <article class="benefit-card reveal">
                    <span class="benefit-icon" aria-hidden="true">
                        <svg viewBox="0 0 32 32" focusable="false"><path d="M12 20l-3 3a5 5 0 0 1-7-7l5-5a5 5 0 0 1 7 0M20 12l3-3a5 5 0 0 1 7 7l-5 5a5 5 0 0 1-7 0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M12 20l8-8" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </span>
                    <h3>{{ __('site.home.benefits.items.compatible.title') }}</h3>
                    <p>{{ __('site.home.benefits.items.compatible.text') }}</p>
                </article>
                <article class="benefit-card reveal">
                    <span class="benefit-icon" aria-hidden="true">
                        <svg viewBox="0 0 32 32" focusable="false"><path d="M18 3L7 18h7l-2 11 14-17h-8l0-9z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                    </span>
                    <h3>{{ __('site.home.benefits.items.energy.title') }}</h3>
                    <p>{{ __('site.home.benefits.items.energy.text') }}</p>
                </article>
                <article class="benefit-card reveal">
                    <span class="benefit-icon" aria-hidden="true">
                        <svg viewBox="0 0 32 32" focusable="false"><path d="M16 3l10 4v8c0 7-4.5 11.5-10 14-5.5-2.5-10-7-10-14V7l10-4z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M11.5 16l3.2 3.2 6-6.2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <h3>{{ __('site.home.benefits.items.privacy.title') }}</h3>
                    <p>{{ __('site.home.benefits.items.privacy.text') }}</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section section-dark">
        <div class="container">
            <div class="section-head section-head-inverse">
                <div>
                    <p class="eyebrow eyebrow-light">{{ __('site.home.usecases.eyebrow') }}</p>
                    <h2>{{ __('site.home.usecases.title') }}</h2>
                    <p class="section-text">{{ __('site.home.usecases.text') }}</p>
                </div>
                <a class="text-link text-link-light" href="{{ lroute('use_cases') }}">{{ __('site.home.usecases.cta') }} <span aria-hidden="true">→</span></a>
            </div>

            <div class="usecase-grid">
                @php
                    $previewSectors = [
                        ['key' => 'home', 'image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=900&q=80'],
                        ['key' => 'business', 'image' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=900&q=80'],
                        ['key' => 'commerce', 'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=900&q=80'],
                    ];
                @endphp
                @foreach ($previewSectors as $sector)
                    <a class="usecase-card" href="{{ lroute('use_cases') }}">
                        <img src="{{ $sector['image'] }}" alt="{{ __('site.use_cases.sectors.'.$sector['key'].'.title') }}" width="900" height="600" loading="lazy">
                        <span class="usecase-overlay" aria-hidden="true"></span>
                        <span class="usecase-content">
                            <span class="usecase-tag">{{ __('site.home.usecases.eyebrow') }}</span>
                            <strong>{{ __('site.use_cases.sectors.'.$sector['key'].'.title') }}</strong>
                            <span class="usecase-text">{{ __('site.use_cases.sectors.'.$sector['key'].'.text') }}</span>
                            <span class="usecase-arrow" aria-hidden="true">→</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container app-section">
            <div class="app-copy">
                <p class="eyebrow">{{ __('site.home.app.eyebrow') }}</p>
                <h2>{{ __('site.home.app.title') }}</h2>
                <p class="section-text">{{ __('site.home.app.text') }}</p>
                <ul class="check-list">
                    <li>{{ __('site.home.app.bullets.control') }}</li>
                    <li>{{ __('site.home.app.bullets.scenes') }}</li>
                    <li>{{ __('site.home.app.bullets.energy') }}</li>
                </ul>
                <a class="button button-primary" href="{{ lroute('app') }}">{{ __('site.home.app.cta') }} <span aria-hidden="true">→</span></a>
            </div>
            <div class="app-visual" aria-hidden="true">
                <div class="phone">
                    <div class="phone-notch"></div>
                    <div class="phone-screen">
                        <div class="phone-head">
                            <span>{{ __('site.common.home') }}</span>
                            <span class="phone-avatar">S</span>
                        </div>
                        <div class="phone-hero">
                            <span>{{ __('site.home.app.bullets.energy') }}</span>
                            <strong>1.24 kWh</strong>
                            <div class="phone-bars"><i></i><i></i><i></i><i></i><i></i><i></i></div>
                        </div>
                        <div class="phone-row"><span></span><b>{{ __('site.home.app.bullets.control') }}</b></div>
                        <div class="phone-row"><span></span><b>{{ __('site.home.app.bullets.scenes') }}</b></div>
                        <div class="phone-row"><span></span><b>{{ __('site.home.app.bullets.control') }}</b></div>
                    </div>
                </div>
                <div class="app-orbit app-orbit-one"></div>
                <div class="app-orbit app-orbit-two"></div>
            </div>
        </div>
    </section>

    <section class="compat-strip">
        <div class="container compat-inner">
            <div>
                <p class="eyebrow eyebrow-light">{{ __('site.home.compat.eyebrow') }}</p>
                <h2>{{ __('site.home.compat.title') }}</h2>
                <p>{{ __('site.home.compat.text') }}</p>
            </div>
            <ul class="compat-logos" aria-label="{{ __('site.home.compat.title') }}">
                <li>Alexa</li>
                <li>Google Home</li>
                <li>Apple Home</li>
                <li>SmartThings</li>
                <li>Matter</li>
            </ul>
        </div>
    </section>

    <section class="section">
        <div class="container cta-panel">
            <div class="cta-copy">
                <p class="eyebrow">{{ __('site.home.cta.eyebrow') }}</p>
                <h2>{{ __('site.home.cta.title') }}</h2>
                <p>{{ __('site.home.cta.text') }}</p>
                <div class="cta-actions">
                    <a class="button button-primary" href="{{ lroute('quote') }}">{{ __('site.home.cta.button') }} <span aria-hidden="true">→</span></a>
                    <a class="button button-secondary" href="{{ lroute('contact') }}">{{ __('site.home.cta.secondary') }}</a>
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
            '@type' => 'WebPage',
            'name' => __('site.meta.home.title'),
            'description' => __('site.meta.home.description'),
            'url' => url()->current(),
            'inLanguage' => locale_meta()['hreflang'],
            'isPartOf' => ['@id' => url('/').'#website'],
            'about' => [
                '@type' => 'Thing',
                'name' => 'Shelly smart home solutions',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush
