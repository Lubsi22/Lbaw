@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/LoginPage.css') }}">
@endpush

@section('content')
<div class="authentication-page">
    <div class="authPage">
        <div class="auth-form">
            
            <h2 style="text-align: center; margin-bottom: 1.5rem; color: var(--text-dark);">Reset Password</h2>

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" required placeholder="E-mail" 
                        value="{{ old('email') }}" autofocus autocomplete="email">
                    
                    @error('email')
                        <span class="error" role="alert">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <button class="buttons" type="submit">Send Password Reset Link</button>
            </form>

            @if (session('status'))
                <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-top: 15px; text-align: center;">
                    {{ session('status') }}
                </div>
            @endif
            
            <div class="login-help">
                <p><a href="{{ route('login') }}">Back to Login</a></p>
            </div>

        </div>
    </div>
</div>
@endsection