@extends('layouts.app')

@section('content')
    <x-breadcrumbs :items="[['label' => __('site.nav.use_cases')]]" />

    <section class="page-hero page-hero-compact">
        <div class="container page-hero-inner">
            <div class="page-hero-copy">
                <p class="eyebrow">{{ __('site.use_cases.eyebrow') }}</p>
                <h1>{{ __('site.use_cases.title') }}</h1>
                <p class="page-hero-text">{{ __('site.use_cases.intro') }}</p>
                <div class="page-hero-actions">
                    <a class="button button-primary" href="{{ lroute('quote') }}">{{ __('site.common.request_quote') }} <span aria-hidden="true">→</span></a>
                    <a class="button button-secondary" href="{{ lroute('products') }}">{{ __('site.nav.products') }}</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <p class="eyebrow">{{ __('site.use_cases.eyebrow') }}</p>
                    <h2>{{ __('site.use_cases.sectors_title') }}</h2>
                </div>
            </div>

            @php
                $sectorImages = [
                    'home' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=900&q=80',
                    'apartment' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=900&q=80',
                    'business' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=900&q=80',
                    'commerce' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=900&q=80',
                    'hotel' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=900&q=80',
                    'industry' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=900&q=80',
                ];
            @endphp

            <div class="sector-grid">
                @foreach ($sectorImages as $key => $image)
                    <article class="sector-card reveal">
                        <div class="sector-media">
                            <img src="{{ $image }}" alt="{{ __('site.use_cases.sectors.'.$key.'.title') }}" width="900" height="600" loading="lazy">
                        </div>
                        <div class="sector-body">
                            <h3>{{ __('site.use_cases.sectors.'.$key.'.title') }}</h3>
                            <p>{{ __('site.use_cases.sectors.'.$key.'.text') }}</p>
                            <a href="{{ lroute('quote') }}">{{ __('site.common.request_quote') }} <span aria-hidden="true">→</span></a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section-muted">
        <div class="container">
            <div class="section-head">
                <div>
                    <p class="eyebrow">{{ __('site.use_cases.eyebrow') }}</p>
                    <h2>{{ __('site.use_cases.scenarios_title') }}</h2>
                </div>
            </div>

            <div class="scenario-grid">
                <article class="scenario-card reveal">
                    <span class="scenario-icon" aria-hidden="true">
                        <svg viewBox="0 0 32 32" focusable="false"><path d="M16 4c-5.5 0-9.5 3.9-9.5 9 0 3.5 1.9 6 4 8 1.3 1.2 1.7 2.4 1.7 4h7.6c0-1.6.4-2.8 1.7-4 2.1-2 4-4.5 4-8 0-5.1-4-9-9.5-9z" fill="none" stroke="currentColor" stroke-width="2"/><path d="M13 28h6M13.5 25h5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </span>
                    <h3>{{ __('site.use_cases.scenarios.lighting.title') }}</h3>
                    <p>{{ __('site.use_cases.scenarios.lighting.text') }}</p>
                </article>
                <article class="scenario-card reveal">
                    <span class="scenario-icon" aria-hidden="true">
                        <svg viewBox="0 0 32 32" focusable="false"><path d="M18 3L7 18h7l-2 11 14-17h-8V3z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                    </span>
                    <h3>{{ __('site.use_cases.scenarios.energy.title') }}</h3>
                    <p>{{ __('site.use_cases.scenarios.energy.text') }}</p>
                </article>
                <article class="scenario-card reveal">
                    <span class="scenario-icon" aria-hidden="true">
                        <svg viewBox="0 0 32 32" focusable="false"><path d="M16 3l10 4v8c0 7-4.5 11.5-10 14-5.5-2.5-10-7-10-14V7l10-4z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M11.5 16l3.2 3.2 6-6.2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <h3>{{ __('site.use_cases.scenarios.security.title') }}</h3>
                    <p>{{ __('site.use_cases.scenarios.security.text') }}</p>
                </article>
                <article class="scenario-card reveal">
                    <span class="scenario-icon" aria-hidden="true">
                        <svg viewBox="0 0 32 32" focusable="false"><path d="M12 4v17M16 4v17M20 4v17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M8 25a6 6 0 0 1 8 0 6 6 0 0 1 8 0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </span>
                    <h3>{{ __('site.use_cases.scenarios.comfort.title') }}</h3>
                    <p>{{ __('site.use_cases.scenarios.comfort.text') }}</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head section-head-center">
                <div>
                    <h2>{{ __('site.use_cases.results_title') }}</h2>
                </div>
            </div>
            <div class="result-grid">
                <div class="result-card">
                    <strong>{{ __('site.use_cases.results.savings.value') }}</strong>
                    <span>{{ __('site.use_cases.results.savings.label') }}</span>
                </div>
                <div class="result-card">
                    <strong>{{ __('site.use_cases.results.response.value') }}</strong>
                    <span>{{ __('site.use_cases.results.response.label') }}</span>
                </div>
                <div class="result-card">
                    <strong>{{ __('site.use_cases.results.warranty.value') }}</strong>
                    <span>{{ __('site.use_cases.results.warranty.label') }}</span>
                </div>
                <div class="result-card">
                    <strong>{{ __('site.use_cases.results.nohub.value') }}</strong>
                    <span>{{ __('site.use_cases.results.nohub.label') }}</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container cta-panel cta-panel-light">
            <div class="cta-copy">
                <h2>{{ __('site.use_cases.cta.title') }}</h2>
                <p>{{ __('site.use_cases.cta.text') }}</p>
                <div class="cta-actions">
                    <a class="button button-primary" href="{{ lroute('quote') }}">{{ __('site.use_cases.cta.button') }} <span aria-hidden="true">→</span></a>
                    <a class="button button-secondary" href="{{ lroute('contact') }}">{{ __('site.common.contact_us') }}</a>
                </div>
            </div>
            <div class="cta-art cta-art-light" aria-hidden="true">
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
            '@type' => 'CollectionPage',
            'name' => __('site.use_cases.title'),
            'description' => __('site.meta.use_cases.description'),
            'url' => url()->current(),
            'inLanguage' => locale_meta()['hreflang'],
            'isPartOf' => ['@id' => url('/').'#website'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush
