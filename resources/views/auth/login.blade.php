@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/LoginPage.css') }}">
@endpush

@section('content')
<div class="authentication-page">
    <div class="column-left">
        <div class="search-section">
            <h1>Find your <span id="number">Next</span> Chapter</h1>
            <h2>Discover thousands of opportunities tailored for you.</h2>
            <div class="search-bar">
                <form action="{{ route('pages.cards.search') }}" method="GET" class="search-form">
                    <input type="text" name="query" placeholder="Search for jobs..." class="search-input" value="{{ request('query') }}">
                    <button type="submit" class="search-button">Search</button>
                </form>
            </div>
        </div>
    </div>

    <div class="authPage">
        <div class="auth-form">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <label for="username">Username</label>
                    <input id="username" name="username" type="text" value="{{ old('username') }}" placeholder="Username" required autofocus>
                    @error('username')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" placeholder="Password" required autocomplete="current-password">
                    @error('password')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <button class="buttons" type="submit">Login</button>

                <div class="divider">
                    <span>or</span>
                </div>

                <a class="buttons signup-btn" href="{{ route('register') }}">Sign-Up</a>

                @if (session('status'))
                    <p class="success" role="status">{{ session('status') }}</p>
                @endif
            </form>

            <div class="login-help">
                <p>Forgot your Password? <a href="{{ route('password.request') }}">Click Here</a></p>
                <p>Account blocked? <a href="{{ route('appeal.create') }}">Request Unblock</a></p>
            </div>
        </div>
    </div>
</div>
@endsection