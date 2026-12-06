@extends('layouts.app')

@section('content')
    <x-breadcrumbs :items="[['label' => __('site.nav.quote')]]" />

    <section class="page-hero page-hero-compact">
        <div class="container page-hero-inner">
            <div class="page-hero-copy">
                <p class="eyebrow">{{ __('site.quote.eyebrow') }}</p>
                <h1>{{ __('site.quote.title') }}</h1>
                <p class="page-hero-text">{{ __('site.quote.text') }}</p>
                <div class="page-hero-actions">
                    <a class="button button-primary" href="#quote-form">{{ __('site.quote.form.submit') }} <span aria-hidden="true">↓</span></a>
                    <a class="button button-secondary" href="tel:{{ config('company.phone_href') }}">{{ __('site.common.call') }} {{ config('company.phone') }}</a>
                </div>
            </div>
            <div class="promise-card">
                <span class="promise-badge">{{ __('site.common.response_time') }}</span>
                <p class="promise-title">{{ __('site.quote.aside.title') }}</p>
                <p class="promise-text">{{ __('site.quote.aside.text') }}</p>
                <div class="promise-score">
                    <strong>24 h</strong>
                    <span>{{ __('site.quote.faq.delay.q') }}</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2 class="sr-only">{{ __('site.quote.benefits_title') }}</h2>
            <div class="benefit-grid benefit-grid-four">
                @foreach (['study', 'authentic', 'installers', 'warranty'] as $benefit)
                    <article class="benefit-card reveal">
                        <span class="benefit-icon" aria-hidden="true">
                            <svg viewBox="0 0 32 32" focusable="false"><path d="M6 16.5l6 6L26 8.5" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <h3>{{ __('site.quote.benefits.'.$benefit.'.title') }}</h3>
                        <p>{{ __('site.quote.benefits.'.$benefit.'.text') }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section-muted">
        <div class="container">
            <div class="section-head">
                <div>
                    <p class="eyebrow">{{ __('site.quote.eyebrow') }}</p>
                    <h2>{{ __('site.quote.process_title') }}</h2>
                </div>
            </div>
            <ol class="steps steps-three">
                @foreach (['describe', 'study', 'receive'] as $index => $step)
                    <li class="step reveal">
                        <span class="step-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3>{{ __('site.quote.process.'.$step.'.title') }}</h3>
                        <p>{{ __('site.quote.process.'.$step.'.text') }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="section" id="quote-form">
        <div class="container form-layout">
            <div class="form-panel">
                <p class="eyebrow">{{ __('site.quote.eyebrow') }}</p>
                <h2>{{ __('site.quote.form.title') }}</h2>
                <p class="form-intro">{{ __('site.quote.form.text') }}</p>

                @if (session('status'))
                    <div class="alert alert-success" role="status">
                        <span aria-hidden="true">✓</span>
                        <p>{{ session('status') }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route(app()->getLocale().'.quote.submit') }}" class="form">
                    @csrf

                    <div class="form-grid">
                        <div class="field">
                            <label for="quote-name">{{ __('site.form.name') }} <span aria-hidden="true">*</span></label>
                            <input id="quote-name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name"
                                   @error('name') aria-invalid="true" aria-describedby="quote-name-error" @enderror>
                            @error('name')
                                <p class="field-error" id="quote-name-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="quote-email">{{ __('site.form.email') }} <span aria-hidden="true">*</span></label>
                            <input id="quote-email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                                   @error('email') aria-invalid="true" aria-describedby="quote-email-error" @enderror>
                            @error('email')
                                <p class="field-error" id="quote-email-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="quote-phone">{{ __('site.form.phone') }} <span aria-hidden="true">*</span></label>
                            <input id="quote-phone" name="phone" type="tel" value="{{ old('phone') }}" required autocomplete="tel"
                                   @error('phone') aria-invalid="true" aria-describedby="quote-phone-error" @enderror>
                            @error('phone')
                                <p class="field-error" id="quote-phone-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="quote-city">{{ __('site.form.city') }} <span aria-hidden="true">*</span></label>
                            <input id="quote-city" name="city" type="text" value="{{ old('city') }}" required autocomplete="address-level2"
                                   @error('city') aria-invalid="true" aria-describedby="quote-city-error" @enderror>
                            @error('city')
                                <p class="field-error" id="quote-city-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field field-full">
                            <label for="quote-project-type">{{ __('site.form.project_type') }} <span aria-hidden="true">*</span></label>
                            <select id="quote-project-type" name="project_type" required
                                    @error('project_type') aria-invalid="true" aria-describedby="quote-project-type-error" @enderror>
                                <option value="">{{ __('site.quote.form.project_type_placeholder') }}</option>
                                @foreach (__('site.quote.form.project_types') as $value => $label)
                                    <option value="{{ $value }}" @selected(old('project_type') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('project_type')
                                <p class="field-error" id="quote-project-type-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field field-full">
                            <label for="quote-products">{{ __('site.form.products') }} <span class="field-hint">({{ __('site.form.optional') }})</span></label>
                            <input id="quote-products" name="products" type="text" value="{{ old('products') }}" placeholder="{{ __('site.quote.form.products_placeholder') }}"
                                   @error('products') aria-invalid="true" aria-describedby="quote-products-error" @enderror>
                            @error('products')
                                <p class="field-error" id="quote-products-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field field-full">
                            <label for="quote-message">{{ __('site.form.message') }} <span class="field-hint">({{ __('site.form.optional') }})</span></label>
                            <textarea id="quote-message" name="message" rows="5" placeholder="{{ __('site.quote.form.message_placeholder') }}"
                                      @error('message') aria-invalid="true" aria-describedby="quote-message-error" @enderror>{{ old('message') }}</textarea>
                            @error('message')
                                <p class="field-error" id="quote-message-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <label class="checkbox @error('consent') checkbox-error @enderror">
                        <input type="checkbox" name="consent" value="1" required @checked(old('consent'))>
                        <span>{{ __('site.form.consent_text') }}</span>
                    </label>
                    @error('consent')
                        <p class="field-error">{{ $message }}</p>
                    @enderror

                    <button class="button button-primary button-block" type="submit">
                        {{ __('site.quote.form.submit') }}
                        <span aria-hidden="true">→</span>
                    </button>
                </form>
            </div>

            <aside class="form-aside">
                <div class="aside-card">
                    <h2>{{ __('site.quote.aside.title') }}</h2>
                    <p>{{ __('site.quote.aside.text') }}</p>
                    <ul class="contact-list">
                        <li>
                            <span aria-hidden="true">✆</span>
                            <a href="tel:{{ config('company.phone_href') }}">{{ config('company.phone') }}</a>
                        </li>
                        <li>
                            <span aria-hidden="true">✉</span>
                            <a href="mailto:{{ config('company.email') }}">{{ config('company.email') }}</a>
                        </li>
                        <li>
                            <span aria-hidden="true">◷</span>
                            <span>{{ __('site.quote.aside.hours') }}</span>
                        </li>
                        <li>
                            <span aria-hidden="true">⌖</span>
                            <span>{{ __('site.quote.aside.coverage') }}</span>
                        </li>
                    </ul>
                    <a class="button button-secondary button-block" href="https://wa.me/{{ config('company.whatsapp_href') }}" target="_blank" rel="noopener noreferrer">
                        {{ __('site.common.whatsapp') }} · {{ config('company.whatsapp') }}
                    </a>
                </div>
            </aside>
        </div>
    </section>

    <section class="section section-muted">
        <div class="container faq-layout">
            <div class="faq-intro">
                <p class="eyebrow">{{ __('site.quote.eyebrow') }}</p>
                <h2>{{ __('site.quote.faq_title') }}</h2>
            </div>
            <div class="faq-list">
                @foreach (['free', 'delay', 'install'] as $faq)
                    <details class="faq-item">
                        <summary>{{ __('site.quote.faq.'.$faq.'.q') }}</summary>
                        <p>{{ __('site.quote.faq.'.$faq.'.a') }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@push('head')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => __('site.meta.quote.title'),
            'description' => __('site.meta.quote.description'),
            'url' => url()->current(),
            'inLanguage' => locale_meta()['hreflang'],
            'isPartOf' => ['@id' => url('/').'#website'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect(['free', 'delay', 'install'])->map(fn (string $faq): array => [
                '@type' => 'Question',
                'name' => __('site.quote.faq.'.$faq.'.q'),
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => __('site.quote.faq.'.$faq.'.a'),
                ],
            ])->all(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush
