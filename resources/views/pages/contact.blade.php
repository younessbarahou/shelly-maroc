@extends('layouts.app')

@section('content')
    <x-breadcrumbs :items="[['label' => __('site.nav.contact')]]" />

    <section class="page-hero page-hero-compact">
        <div class="container page-hero-inner">
            <div class="page-hero-copy">
                <p class="eyebrow">{{ __('site.contact.eyebrow') }}</p>
                <h1>{{ __('site.contact.title') }}</h1>
                <p class="page-hero-text">{{ __('site.contact.text') }}</p>
                <div class="page-hero-actions">
                    <a class="button button-primary" href="#contact-form">{{ __('site.contact.form.submit') }} <span aria-hidden="true">↓</span></a>
                    <a class="button button-secondary" href="https://wa.me/{{ config('company.whatsapp_href') }}" target="_blank" rel="noopener noreferrer">
                        {{ __('site.common.whatsapp') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="contact-cards">
                <a class="contact-card" href="mailto:{{ config('company.email') }}">
                    <span class="contact-card-icon" aria-hidden="true">
                        <svg viewBox="0 0 32 32" focusable="false"><rect x="4" y="7" width="24" height="18" rx="3" fill="none" stroke="currentColor" stroke-width="2"/><path d="M5 9l11 8 11-8" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="contact-card-label">{{ __('site.contact.cards.email') }}</span>
                    <strong>{{ config('company.email') }}</strong>
                    <span class="contact-card-link">{{ __('site.common.email') }} <span aria-hidden="true">→</span></span>
                </a>

                <a class="contact-card" href="tel:{{ config('company.phone_href') }}">
                    <span class="contact-card-icon" aria-hidden="true">
                        <svg viewBox="0 0 32 32" focusable="false"><path d="M9 4h4l2 5-2.5 2a16 16 0 0 0 8.5 8.5l2-2.5 5 2v4a3 3 0 0 1-3.3 3A21 21 0 0 1 6 6.3 3 3 0 0 1 9 4z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="contact-card-label">{{ __('site.contact.cards.phone') }}</span>
                    <strong>{{ config('company.phone') }}</strong>
                    <span class="contact-card-link">{{ __('site.common.call') }} <span aria-hidden="true">→</span></span>
                </a>

                <a class="contact-card" href="https://wa.me/{{ config('company.whatsapp_href') }}" target="_blank" rel="noopener noreferrer">
                    <span class="contact-card-icon" aria-hidden="true">
                        <svg viewBox="0 0 32 32" focusable="false"><path d="M16 4a12 12 0 0 0-10.3 18.1L4 28l6.1-1.6A12 12 0 1 0 16 4z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M12 11c-.5 0-1 .5-1.2 1.2-.3 1.3.4 3 1.7 4.6 1.3 1.6 3 2.5 4.4 2.6.9.1 1.5-.4 1.7-1l.3-1.1-2-1.1-1 .9c-1.2-.5-2.3-1.6-2.9-2.9l.9-.9-1.1-2c-.3-.2-.5-.3-.8-.3z" fill="currentColor"/></svg>
                    </span>
                    <span class="contact-card-label">{{ __('site.contact.cards.whatsapp') }}</span>
                    <strong>{{ config('company.whatsapp') }}</strong>
                    <span class="contact-card-link">{{ __('site.common.whatsapp') }} <span aria-hidden="true">→</span></span>
                </a>

                <a class="contact-card" href="{{ config('company.map_url') }}" target="_blank" rel="noopener noreferrer">
                    <span class="contact-card-icon" aria-hidden="true">
                        <svg viewBox="0 0 32 32" focusable="false"><path d="M16 4a9 9 0 0 1 9 9c0 6-9 15-9 15S7 19 7 13a9 9 0 0 1 9-9z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><circle cx="16" cy="13" r="3.2" fill="none" stroke="currentColor" stroke-width="2"/></svg>
                    </span>
                    <span class="contact-card-label">{{ __('site.contact.cards.address') }}</span>
                    <strong>{{ config('company.address.street') }}</strong>
                    <span class="contact-card-link">{{ config('company.address.city') }} <span aria-hidden="true">→</span></span>
                </a>
            </div>
        </div>
    </section>

    <section class="section section-muted" id="contact-form">
        <div class="container form-layout">
            <div class="form-panel">
                <p class="eyebrow">{{ __('site.contact.eyebrow') }}</p>
                <h2>{{ __('site.contact.form.title') }}</h2>
                <p class="form-intro">{{ __('site.contact.form.text') }}</p>

                @if (session('status'))
                    <div class="alert alert-success" role="status">
                        <span aria-hidden="true">✓</span>
                        <p>{{ session('status') }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route(app()->getLocale().'.contact.submit') }}" class="form">
                    @csrf

                    <div class="form-grid">
                        <div class="field">
                            <label for="contact-name">{{ __('site.form.name') }} <span aria-hidden="true">*</span></label>
                            <input id="contact-name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name"
                                   @error('name') aria-invalid="true" aria-describedby="contact-name-error" @enderror>
                            @error('name')
                                <p class="field-error" id="contact-name-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="contact-email">{{ __('site.form.email') }} <span aria-hidden="true">*</span></label>
                            <input id="contact-email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                                   @error('email') aria-invalid="true" aria-describedby="contact-email-error" @enderror>
                            @error('email')
                                <p class="field-error" id="contact-email-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="contact-phone">{{ __('site.form.phone') }} <span class="field-hint">({{ __('site.form.optional') }})</span></label>
                            <input id="contact-phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel"
                                   @error('phone') aria-invalid="true" aria-describedby="contact-phone-error" @enderror>
                            @error('phone')
                                <p class="field-error" id="contact-phone-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="contact-subject">{{ __('site.form.subject') }} <span aria-hidden="true">*</span></label>
                            <input id="contact-subject" name="subject" type="text" value="{{ old('subject') }}" required
                                   placeholder="{{ __('site.contact.form.subject_placeholder') }}"
                                   @error('subject') aria-invalid="true" aria-describedby="contact-subject-error" @enderror>
                            @error('subject')
                                <p class="field-error" id="contact-subject-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field field-full">
                            <label for="contact-message">{{ __('site.form.message') }} <span aria-hidden="true">*</span></label>
                            <textarea id="contact-message" name="message" rows="6" required
                                      placeholder="{{ __('site.contact.form.message_placeholder') }}"
                                      @error('message') aria-invalid="true" aria-describedby="contact-message-error" @enderror>{{ old('message') }}</textarea>
                            @error('message')
                                <p class="field-error" id="contact-message-error">{{ $message }}</p>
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
                        {{ __('site.contact.form.submit') }}
                        <span aria-hidden="true">→</span>
                    </button>
                </form>
            </div>

            <aside class="form-aside">
                <div class="aside-card">
                    <h2>{{ __('site.contact.office.title') }}</h2>
                    <p>{{ __('site.contact.office.text') }}</p>
                    <ul class="contact-list">
                        <li>
                            <span aria-hidden="true">⌖</span>
                            <span>{{ config('company.address.street') }}, {{ config('company.address.city') }}</span>
                        </li>
                        <li>
                            <span aria-hidden="true">◷</span>
                            <span>{{ __('site.contact.office.hours') }}</span>
                        </li>
                        <li>
                            <span aria-hidden="true">✆</span>
                            <a href="tel:{{ config('company.phone_href') }}">{{ config('company.phone') }}</a>
                        </li>
                        <li>
                            <span aria-hidden="true">✉</span>
                            <a href="mailto:{{ config('company.email') }}">{{ config('company.email') }}</a>
                        </li>
                    </ul>
                    <a class="button button-secondary button-block" href="{{ config('company.map_url') }}" target="_blank" rel="noopener noreferrer">
                        {{ __('site.contact.office.map') }}
                    </a>
                </div>

                <div class="aside-card aside-card-accent">
                    <h2>{{ __('site.contact.partners.title') }}</h2>
                    <p>{{ __('site.contact.partners.text') }}</p>
                    <a class="button button-light button-block" href="mailto:{{ config('company.email') }}?subject={{ rawurlencode(__('site.contact.partners.title')) }}">
                        {{ __('site.contact.partners.cta') }}
                    </a>
                </div>
            </aside>
        </div>
    </section>

    <section class="contact-map" aria-label="{{ __('site.contact.office.title') }}">
        <iframe
            title="{{ __('site.contact.office.title') }} — {{ config('company.address.city') }}"
            src="https://maps.google.com/maps?q={{ urlencode(config('company.address.street').', '.config('company.address.city')) }}&z=14&output=embed"
            width="1600"
            height="430"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
    </section>
@endsection

@push('head')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'ContactPage',
            'name' => __('site.meta.contact.title'),
            'description' => __('site.meta.contact.description'),
            'url' => url()->current(),
            'inLanguage' => locale_meta()['hreflang'],
            'isPartOf' => ['@id' => url('/').'#website'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            '@id' => url('/').'#localbusiness',
            'name' => config('app.name'),
            'image' => asset('favicon.svg'),
            'url' => lroute('contact'),
            'telephone' => config('company.phone'),
            'email' => config('company.email'),
            'priceRange' => 'MAD',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => config('company.address.street'),
                'addressLocality' => config('company.address.city'),
                'addressCountry' => config('company.address.country_code'),
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => config('company.coordinates.latitude'),
                'longitude' => config('company.coordinates.longitude'),
            ],
            'openingHoursSpecification' => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens' => '09:00',
                'closes' => '18:00',
            ],
            'areaServed' => 'MA',
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush
