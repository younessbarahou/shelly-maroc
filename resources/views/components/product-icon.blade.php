@props(['icon' => 'relay'])

@switch($icon)
    @case('relay')
        <svg {{ $attributes }} viewBox="0 0 120 120" aria-hidden="true" focusable="false">
            <rect x="27" y="22" width="66" height="76" rx="10" fill="currentColor" opacity=".12"/>
            <rect x="35" y="30" width="50" height="60" rx="7" fill="none" stroke="currentColor" stroke-width="3"/>
            <rect x="45" y="41" width="30" height="16" rx="3" fill="currentColor" opacity=".25"/>
            <circle cx="49" cy="72" r="6" fill="none" stroke="currentColor" stroke-width="3"/>
            <circle cx="71" cy="72" r="6" fill="none" stroke="currentColor" stroke-width="3"/>
            <path d="M43 22V13M77 22V13M43 98v9M77 98v9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
        </svg>
    @break

    @case('din')
        <svg {{ $attributes }} viewBox="0 0 120 120" aria-hidden="true" focusable="false">
            <rect x="18" y="26" width="84" height="68" rx="6" fill="currentColor" opacity=".12"/>
            <rect x="26" y="34" width="68" height="52" rx="4" fill="none" stroke="currentColor" stroke-width="3"/>
            <path d="M40 34v52M56 34v52M72 34v52" stroke="currentColor" stroke-width="2.5" opacity=".55"/>
            <circle cx="48" cy="60" r="4" fill="currentColor"/>
            <circle cx="64" cy="60" r="4" fill="currentColor"/>
            <circle cx="80" cy="60" r="4" fill="currentColor"/>
            <path d="M26 86h68" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
        </svg>
    @break

    @case('dimmer')
        <svg {{ $attributes }} viewBox="0 0 120 120" aria-hidden="true" focusable="false">
            <rect x="25" y="22" width="70" height="76" rx="10" fill="currentColor" opacity=".12"/>
            <rect x="33" y="30" width="54" height="60" rx="7" fill="none" stroke="currentColor" stroke-width="3"/>
            <circle cx="60" cy="60" r="17" fill="none" stroke="currentColor" stroke-width="3"/>
            <path d="M60 49v11l8 6" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
            <path d="M44 100h32" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
        </svg>
    @break

    @case('rgbw')
        <svg {{ $attributes }} viewBox="0 0 120 120" aria-hidden="true" focusable="false">
            <rect x="20" y="40" width="80" height="40" rx="8" fill="currentColor" opacity=".12"/>
            <path d="M30 60c8-18 16 18 24 0s16 18 24 0 10 12 12 0" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
            <circle cx="40" cy="93" r="5" fill="currentColor" opacity=".55"/>
            <circle cx="60" cy="93" r="5" fill="currentColor" opacity=".4"/>
            <circle cx="80" cy="93" r="5" fill="currentColor" opacity=".25"/>
        </svg>
    @break

    @case('bulb')
        <svg {{ $attributes }} viewBox="0 0 120 120" aria-hidden="true" focusable="false">
            <path d="M60 16c-17 0-30 13-30 29 0 11 6 19 13 25 4 4 5 7 5 12h24c0-5 1-8 5-12 7-6 13-14 13-25 0-16-13-29-30-29z" fill="currentColor" opacity=".14"/>
            <path d="M60 20c-15 0-26 11-26 25 0 10 5 16 11 22 4 4 7 8 7 14h16c0-6 3-10 7-14 6-6 11-12 11-22 0-14-11-25-26-25z" fill="none" stroke="currentColor" stroke-width="3"/>
            <path d="M50 90h20M52 98h16M55 106h10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
        </svg>
    @break

    @case('plug')
        <svg {{ $attributes }} viewBox="0 0 120 120" aria-hidden="true" focusable="false">
            <rect x="30" y="26" width="60" height="68" rx="14" fill="currentColor" opacity=".12"/>
            <rect x="38" y="34" width="44" height="52" rx="10" fill="none" stroke="currentColor" stroke-width="3"/>
            <circle cx="51" cy="57" r="4" fill="currentColor"/>
            <circle cx="69" cy="57" r="4" fill="currentColor"/>
            <path d="M60 70v8" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
            <path d="M52 20v-8M68 20v-8" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
        </svg>
    @break

    @case('meter')
        <svg {{ $attributes }} viewBox="0 0 120 120" aria-hidden="true" focusable="false">
            <rect x="22" y="24" width="76" height="72" rx="9" fill="currentColor" opacity=".12"/>
            <rect x="31" y="33" width="58" height="54" rx="6" fill="none" stroke="currentColor" stroke-width="3"/>
            <path d="M40 72a20 20 0 0 1 40 0" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
            <path d="M60 72l11-14" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
            <circle cx="60" cy="72" r="3.5" fill="currentColor"/>
        </svg>
    @break

    @case('smoke')
        <svg {{ $attributes }} viewBox="0 0 120 120" aria-hidden="true" focusable="false">
            <circle cx="60" cy="60" r="37" fill="currentColor" opacity=".12"/>
            <circle cx="60" cy="60" r="37" fill="none" stroke="currentColor" stroke-width="3"/>
            <circle cx="60" cy="60" r="14" fill="none" stroke="currentColor" stroke-width="3"/>
            <path d="M60 23v8M60 89v8M23 60h8M89 60h8M34 34l6 6M80 80l6 6M86 34l-6 6M40 80l-6 6" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
        </svg>
    @break

    @case('motion')
        <svg {{ $attributes }} viewBox="0 0 120 120" aria-hidden="true" focusable="false">
            <path d="M44 92c0-20 10-32 26-40" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
            <circle cx="42" cy="92" r="7" fill="currentColor" opacity=".55"/>
            <path d="M56 82c4-12 10-20 22-26M64 88c6-14 14-23 28-30" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" opacity=".55"/>
            <circle cx="84" cy="34" r="8" fill="none" stroke="currentColor" stroke-width="3"/>
        </svg>
    @break

    @case('door')
        <svg {{ $attributes }} viewBox="0 0 120 120" aria-hidden="true" focusable="false">
            <rect x="30" y="20" width="40" height="80" rx="4" fill="currentColor" opacity=".12"/>
            <rect x="30" y="20" width="40" height="80" rx="4" fill="none" stroke="currentColor" stroke-width="3"/>
            <circle cx="61" cy="62" r="3" fill="currentColor"/>
            <rect x="80" y="34" width="16" height="24" rx="3" fill="none" stroke="currentColor" stroke-width="3"/>
            <rect x="80" y="64" width="16" height="24" rx="3" fill="none" stroke="currentColor" stroke-width="3"/>
            <path d="M76 46h4M76 76h4" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
        </svg>
    @break

    @case('flood')
        <svg {{ $attributes }} viewBox="0 0 120 120" aria-hidden="true" focusable="false">
            <path d="M60 20c9 13 18 24 18 33a18 18 0 1 1-36 0c0-9 9-20 18-33z" fill="currentColor" opacity=".14"/>
            <path d="M60 20c9 13 18 24 18 33a18 18 0 1 1-36 0c0-9 9-20 18-33z" fill="none" stroke="currentColor" stroke-width="3"/>
            <path d="M26 96c8 0 8-7 16-7s8 7 16 7 8-7 16-7 8 7 16 7" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
        </svg>
    @break

    @case('climate')
        <svg {{ $attributes }} viewBox="0 0 120 120" aria-hidden="true" focusable="false">
            <rect x="48" y="20" width="24" height="58" rx="12" fill="currentColor" opacity=".12"/>
            <rect x="48" y="20" width="24" height="58" rx="12" fill="none" stroke="currentColor" stroke-width="3"/>
            <circle cx="60" cy="82" r="14" fill="none" stroke="currentColor" stroke-width="3"/>
            <path d="M60 78v13M54 86h12" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
            <path d="M82 34h8M82 48h8M82 62h8" stroke="currentColor" stroke-width="3" stroke-linecap="round" opacity=".55"/>
        </svg>
    @break

    @case('control')
        <svg {{ $attributes }} viewBox="0 0 120 120" aria-hidden="true" focusable="false">
            <rect x="22" y="30" width="76" height="60" rx="10" fill="currentColor" opacity=".12"/>
            <rect x="30" y="38" width="60" height="44" rx="6" fill="none" stroke="currentColor" stroke-width="3"/>
            <path d="M40 52h16M40 62h10M68 50v20M62 56l6-6 6 6M62 64l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    @break

    @case('display')
        <svg {{ $attributes }} viewBox="0 0 120 120" aria-hidden="true" focusable="false">
            <rect x="20" y="22" width="80" height="64" rx="8" fill="currentColor" opacity=".12"/>
            <rect x="28" y="30" width="64" height="48" rx="5" fill="none" stroke="currentColor" stroke-width="3"/>
            <path d="M52 100h16M60 86v14" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
            <path d="M40 48h14M40 58h22M40 68h10" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" opacity=".55"/>
            <circle cx="80" cy="52" r="5" fill="none" stroke="currentColor" stroke-width="2.5"/>
        </svg>
    @break

    @case('button')
        <svg {{ $attributes }} viewBox="0 0 120 120" aria-hidden="true" focusable="false">
            <circle cx="60" cy="60" r="34" fill="currentColor" opacity=".12"/>
            <circle cx="60" cy="60" r="34" fill="none" stroke="currentColor" stroke-width="3"/>
            <circle cx="60" cy="60" r="13" fill="none" stroke="currentColor" stroke-width="3"/>
            <path d="M60 18v-6M60 108v-6M18 60h-6M108 60h-6" stroke="currentColor" stroke-width="3" stroke-linecap="round" opacity=".55"/>
        </svg>
    @break

    @case('shield')
        <svg {{ $attributes }} viewBox="0 0 120 120" aria-hidden="true" focusable="false">
            <path d="M60 16l32 13v25c0 22-13 38-32 46-19-8-32-24-32-46V29l32-13z" fill="currentColor" opacity=".12"/>
            <path d="M60 16l32 13v25c0 22-13 38-32 46-19-8-32-24-32-46V29l32-13z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/>
            <path d="M48 59l9 9 17-18" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    @break

    @case('accessory')
        <svg {{ $attributes }} viewBox="0 0 120 120" aria-hidden="true" focusable="false">
            <rect x="24" y="44" width="52" height="42" rx="7" fill="currentColor" opacity=".12"/>
            <rect x="24" y="44" width="52" height="42" rx="7" fill="none" stroke="currentColor" stroke-width="3"/>
            <path d="M40 44V32a7 7 0 0 1 7-7h6a7 7 0 0 1 7 7v12" fill="none" stroke="currentColor" stroke-width="3"/>
            <path d="M76 60h9a6 6 0 0 1 6 6v14" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
            <circle cx="91" cy="88" r="6" fill="none" stroke="currentColor" stroke-width="3"/>
            <path d="M34 58h12M34 68h8" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" opacity=".55"/>
        </svg>
    @break

    @default
        <svg {{ $attributes }} viewBox="0 0 120 120" aria-hidden="true" focusable="false">
            <rect x="28" y="28" width="64" height="64" rx="12" fill="none" stroke="currentColor" stroke-width="3"/>
        </svg>
@endswitch
