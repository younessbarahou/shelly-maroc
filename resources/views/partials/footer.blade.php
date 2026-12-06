@php
    $year = now()->year;
    $address = config('company.address');
@endphp
<footer class="site-footer">
    <div class="container footer-main">
        <div class="footer-brand">
            <a class="brand brand-light" href="{{ lroute('home') }}" aria-label="{{ config('app.name') }} — {{ __('site.nav.home') }}">
                <span class="brand-word">shelly<span class="brand-dot">.</span></span>
                <span class="brand-country">Maroc</span>
            </a>
            <p>{{ __('site.footer.about') }}</p>
            <ul class="footer-contact">
                <li>
                    <span aria-hidden="true">✉</span>
                    <a href="mailto:{{ config('company.email') }}">{{ config('company.email') }}</a>
                </li>
                <li>
                    <span aria-hidden="true">✆</span>
                    <a href="tel:{{ config('company.phone_href') }}">{{ config('company.phone') }}</a>
                </li>
                <li>
                    <span aria-hidden="true">⌖</span>
                    <span>{{ $address['street'] }}, {{ $address['city'] }}</span>
                </li>
            </ul>
        </div>

        <nav class="footer-col" aria-label="{{ __('site.footer.explore') }}">
            <h2>{{ __('site.footer.explore') }}</h2>
            <a href="{{ lroute('products') }}">{{ __('site.nav.products') }}</a>
            <a href="{{ lroute('use_cases') }}">{{ __('site.nav.use_cases') }}</a>
            <a href="{{ lroute('app') }}">{{ __('site.nav.app') }}</a>
            <a href="{{ lroute('quote') }}">{{ __('site.nav.quote') }}</a>
        </nav>

        <nav class="footer-col" aria-label="{{ __('site.footer.company') }}">
            <h2>{{ __('site.footer.company') }}</h2>
            <a href="{{ lroute('contact') }}">{{ __('site.footer.links.about') }}</a>
            <a href="{{ lroute('contact') }}">{{ __('site.footer.links.partners') }}</a>
            <a href="{{ lroute('contact') }}">{{ __('site.footer.links.reseller') }}</a>
            <a href="{{ lroute('contact') }}">{{ __('site.footer.links.careers') }}</a>
        </nav>

        <nav class="footer-col" aria-label="{{ __('site.footer.support') }}">
            <h2>{{ __('site.footer.support') }}</h2>
            <a href="{{ lroute('contact') }}">{{ __('site.footer.links.help') }}</a>
            <a href="{{ lroute('app') }}">{{ __('site.footer.links.compatibility') }}</a>
            <a href="{{ lroute('quote') }}">{{ __('site.footer.links.warranty') }}</a>
            <a href="{{ lroute('contact') }}">{{ __('site.footer.links.shipping') }}</a>
        </nav>

        <div class="footer-newsletter">
            <h2>{{ __('site.footer.newsletter_title') }}</h2>
            <p>{{ __('site.footer.newsletter_text') }}</p>
            <form class="newsletter-form" data-newsletter data-success="{{ __('site.footer.newsletter_success') }}">
                <label class="sr-only" for="newsletter-email">{{ __('site.form.email') }}</label>
                <input id="newsletter-email" name="email" type="email" required placeholder="{{ __('site.footer.newsletter_placeholder') }}" autocomplete="email">
                <button type="submit">{{ __('site.footer.newsletter_button') }} <span aria-hidden="true">→</span></button>
                <p class="form-note" data-newsletter-status role="status" aria-live="polite"></p>
            </form>
        </div>
    </div>

    <div class="container footer-bottom">
        <p>© {{ $year }} {{ config('app.name') }}. {{ __('site.footer.rights') }}</p>
        <div class="footer-legal">
            <a href="{{ lroute('contact') }}">{{ __('site.footer.links.privacy') }}</a>
            <a href="{{ lroute('contact') }}">{{ __('site.footer.links.terms') }}</a>
            <a href="{{ lroute('contact') }}">{{ __('site.footer.links.cookies') }}</a>
        </div>
    </div>
    <div class="container footer-trademark">
        <p>{{ __('site.footer.trademark') }}</p>
    </div>
</footer>
