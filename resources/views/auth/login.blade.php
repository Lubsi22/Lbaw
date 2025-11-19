@extends('layouts.app')

@section('content')
    <div class="authPage">
        <div class="auth-form">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <label for="email">E-mail</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" , placeholder="Username" required
                        autofocus inputmode="email" autocomplete="email">
                    @error('email')
                        <span id="email-error" class="error" role="alert">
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
        </div>
    </div>
@endsection