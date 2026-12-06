@extends('layouts.admin')

@section('title', __('admin.login.title'))

@section('content')
    <div class="admin-login">
        <div class="admin-login-card">
            <a class="admin-brand" href="{{ route('fr.home') }}">
                <span class="brand-word">shelly<span class="brand-dot">.</span></span>
                <span class="admin-brand-label">Maroc</span>
            </a>

            <h1>{{ __('admin.login.title') }}</h1>
            <p class="admin-login-subtitle">{{ __('admin.login.subtitle') }}</p>

            @if ($errors->any())
                <p class="admin-error" role="alert">{{ $errors->first() }}</p>
            @endif

            <form method="POST" action="{{ route('admin.login.attempt') }}">
                @csrf

                <div class="admin-field">
                    <label for="email">{{ __('admin.login.email') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                </div>

                <div class="admin-field">
                    <label for="password">{{ __('admin.login.password') }}</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password">
                </div>

                <label class="admin-check" style="margin-bottom: 1rem;">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                    {{ __('admin.login.remember') }}
                </label>

                <button class="admin-button admin-button-primary admin-button-block" type="submit">
                    {{ __('admin.login.submit') }}
                </button>
            </form>

            <p style="margin: 1.2rem 0 0; font-size: .84rem; text-align: center;">
                <a href="{{ route('fr.home') }}">{{ __('admin.login.back') }}</a>
            </p>
        </div>
    </div>
@endsection
