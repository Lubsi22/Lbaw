@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/LoginPage.css') }}">
<style>
    .text-danger {
        color: #dc2626;
        font-size: 0.9em;
        margin-top: 5px;
        display: block;
    }

    .alert-error {
        background-color: #fee2e2;
        color: #b91c1c;
        padding: 10px;
        border-radius: 4px;
        margin-bottom: 15px;
        border: 1px solid #ef4444;
    }

    input.input-error {
        border-color: #dc2626 !important;
    }
</style>
@endpush


@section('content')
<div class="authentication-page">
    <div class="authPage">
        <div class="auth-form">
            <h1>Request Account Unblock</h1>

            @if(session('success'))
            <div class="success" style="color: green; margin-bottom: 10px;">{{ session('success') }}</div>
            @endif

            @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('appeal.store') }}">
                @csrf

                <label>Email</label>
                <input type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="{{ $errors->has('email') ? 'input-error' : '' }}"
                    required>

                @error('email')
                <span class="text-danger">{{ $message }}</span>
                @enderror

                <label style="margin-top: 15px; display:block;">Message</label>
                <textarea name="message" rows="6" required>{{ old('message') }}</textarea>

                @error('message')
                <span class="text-danger">{{ $message }}</span>
                @enderror

                <button class="buttons" type="submit" style="margin-top: 15px;">Submit Appeal</button>
                <div class="login-help">
                    <p><a href="{{ route('login') }}">Back to Login</a></p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection