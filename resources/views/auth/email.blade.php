@extends('layouts.app')

@section('content')
<div class="authentication-page">
    <div class="authPage">
        <div class="auth-form">
            <div class="field">
                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" required placeholder="E-mail" required
                        autofocus inputmode="text" autocomplete="email">

                    <button class = 'buttons'type="submit">Send Password Reset Link</button>
                </form>
            </div>

            @if (session('status'))
                <p>{{ session('status') }}</p>
            @endif
                
            </form>
        </div>
    </div>
</div>
@endsection