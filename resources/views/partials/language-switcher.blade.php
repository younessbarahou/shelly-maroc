@php
    $currentLocale = app()->getLocale();
    $currentInfo = locale_meta($currentLocale);
@endphp
<details class="lang-switcher">
    <summary>
        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <circle cx="12" cy="12" r="8.5" fill="none" stroke="currentColor" stroke-width="1.6"/>
            <path d="M3.8 12h16.4M12 3.5c2.3 2.2 3.5 5.2 3.5 8.5S14.3 18.3 12 20.5C9.7 18.3 8.5 15.3 8.5 12S9.7 5.7 12 3.5z" fill="none" stroke="currentColor" stroke-width="1.4"/>
        </svg>
        <span class="sr-only">{{ __('site.common.language') }}</span>
        <span>{{ $currentInfo['short'] }}</span>
        <svg class="chevron" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M4 6l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </summary>
    <div class="lang-menu">
        @foreach (supported_locales() as $code => $info)
            <a href="{{ $alternates[$code] }}"
               hreflang="{{ $info['hreflang'] }}"
               lang="{{ $code }}"
               @if ($code === $currentLocale) aria-current="true" @endif>
                <span class="lang-code">{{ $info['short'] }}</span>
                <span>{{ $info['label'] }}</span>
                @if ($code === $currentLocale)
                    <svg class="lang-check" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M3 8.5l3.2 3.2L13 4.8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                @endif
            </a>
        @endforeach
    </div>
</details>
