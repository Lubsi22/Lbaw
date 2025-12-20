@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/LoginPage.css') }}">
@endpush

@section('content')
<div class="authentication-page">
    <div class="authPage">
        <div class="auth-form">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <label for="username">Username</label>
                    <input id="username" name="username" type="username" value="{{ old('username') }}" , placeholder="Username" required
                        autofocus inputmode="text" autocomplete="username">
                    @error('username')
                        <span id="username-error" class="error" role="alert">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" , placeholder="Password" required
                        autocomplete="current-password">
                    @error('password')
                        <span id="password-error" class="error" role="alert">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <button class="buttons" type="submit">Login</button>

                <div class="divider">
                    <span>or</span>
                </div>

                <a class="buttons" href="{{ route('register') }}">Sign-Up</a>

                @if (session('status'))
                    <p class="success" role="status">{{ session('status') }}</p>
                @endif
            </form>
            <div class="login-help">
            <p>
                Forgot your Password? Click <a href="{{ route('password.request') }}">Here</a>
            </p>
            
            <p>
                Account blocked? Request <a href="{{ route('appeal.create') }}">Unblock</a>
            </p>
            </div>
        </div>
    </div>

    <div class="search-section">
        <div class="search-bar">
            <form action="{{ route('pages.cards.search') }}" method="GET" class="search-form">
                <input type="text" name="query" placeholder="Search for jobs..." class="search-input" value="{{ request('query') }}">
                <button type="submit" class="search-button">Search</button>
            </form>
        </div>
    </div>
</div>
@endsection