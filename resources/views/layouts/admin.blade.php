<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', __('admin.admin')) — {{ __('admin.brand') }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="admin-body">
    @auth
        <header class="admin-header">
            <div class="admin-container admin-header-inner">
                <a class="admin-brand" href="{{ route('admin.products.index') }}">
                    <span class="brand-word">shelly<span class="brand-dot">.</span></span>
                    <span class="admin-brand-label">{{ __('admin.admin') }}</span>
                </a>

                <nav class="admin-nav" aria-label="{{ __('admin.dashboard.title') }}">
                    <a href="{{ route('admin.products.index') }}" @if (request()->routeIs('admin.products.*')) aria-current="page" @endif>
                        {{ __('admin.dashboard.title') }}
                    </a>
                    <a href="{{ route('fr.home') }}" target="_blank" rel="noopener">{{ __('admin.dashboard.view_site') }}</a>
                </nav>

                <div class="admin-user">
                    <span class="admin-user-name">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="admin-button admin-button-ghost" type="submit">{{ __('admin.dashboard.logout') }}</button>
                    </form>
                </div>
            </div>
        </header>
    @endauth

    @if (session('status'))
        <div class="admin-container">
            <p class="admin-flash" role="status">{{ session('status') }}</p>
        </div>
    @endif

    <main class="admin-main">
        @yield('content')
    </main>
</body>
</html>
