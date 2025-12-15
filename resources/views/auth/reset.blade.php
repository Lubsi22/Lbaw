@extends('layouts.app')


@push('styles')
<link rel="stylesheet" href="{{ asset('css/LoginPage.css') }}">
@endpush

@section('content')

<div class="authentication-page">
     <div class="authPage">
        <div class="auth-form">
            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <div class="field">
                    <input type="hidden" name="token" value="{{ $token }}">
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ $email }}" required>
                </div>
            
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required placeholder="New password">
                </div>

                <div class="field">
                    <input type="password" name="password_confirmation" required placeholder="Confirm new password">
                </div>

                <button class="buttons" type="submit">Reset Password</button>
            </form>

        </div>
     </div>

    
</div>

@endsection