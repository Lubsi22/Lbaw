@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/LoginPage.css') }}">
@endpush


@section('content')
<div class="authentication-page">
     <div class="authPage">
        <div class="auth-form">
            <h1>Request Account Unblock</h1>

            @if(session('success'))
                <p class="success">{{ session('success') }}</p>
            @endif

            <form method="POST" action="{{ route('appeal.store') }}">
                @csrf

                <label>Email</label>
                <input type="email" name="email" required>

                <label>Message</label>
                <textarea name="message" rows="6" required></textarea>

                <button class="buttons" type="submit">Submit Appeal</button>
            </form>
    </div>
    </div>
</div>
@endsection