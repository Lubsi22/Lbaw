<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/LoginPage.css') }}">
    <link rel="stylesheet" href="{{ asset('css/RoleSelection.css') }}">
    <link rel="stylesheet" href="{{ asset('css/topbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/Register.css') }}">
    <link rel="stylesheet" href="{{ asset(path: 'css/Admin.css') }}">
    <link rel="stylesheet" href="{{ asset(path: 'css/Admin-auth.css') }}">


    @stack('styles')

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>
    @stack('scripts')
</head>

<body>
    <main>
    @php
        // Determine if we're currently inside the auth/register/login flow
        $isAuthFlow = request()->routeIs('login') || request()->routeIs('register') || request()->routeIs('register.form');
    @endphp
    <header class="topbar @auth auth @else guest @endauth @if(! $isAuthFlow) not-login @endif">
            <div class="logo">
                <a href="{{ route('cards.index') }}">JobLens</a>
            </div>

            @auth

                <nav class="menu">
                    @if (Auth::user()->userType === 'seeker')
                        {{-- JOB SEEKER Navigation --}}
                        <a href="#">Dashboard (Seeker)</a>
                        <a href="#">Jobs (Browse)</a>
                        <a href="#">Favorites</a>
                    @elseif (Auth::user()->userType === 'employer')
                        {{-- EMPLOYER Navigation --}}
                        <a href="#">Dashboard (Employer)</a>
                        <a href="#">Post New Job</a>
                        <a href="#">Applicants</a>
                    @endif

                    <a href="#">
                        <img class="messages" src="{{ asset('images/chat_bubble.png') }}">
                    </a>

                    <a href="#">
                        <img class="notifications" src="{{ asset('images/Bell.png') }}">
                    </a>

                    <div class="profile">
                        <img class="avatar" src="{{ asset('images/Profile_Icon.png') }}">
                        <img class="arrow" src="{{ asset('images/keyboard_arrow_down.png') }}">
                    </div>
                </nav>
                
                <a class="button" href="{{ url('/logout') }}"> Logout </a> <span>{{ Auth::user()->name }}</span>
            
                @else
                    <nav class="menu">
                            {{-- Simple navigation for guests --}}
                            <a href="#">Browse Jobs</a>
                            <a href="{{ route('about') }}">About Us</a>
                            <a href="#">Contact Us</a>
                    </nav>    
                    @php
                        $isAuthFlow = request()->routeIs('login') || 
                                    request()->routeIs('register') || 
                                    request()->routeIs('register.form');
                    @endphp
                    @if (!$isAuthFlow)
                        <a class="button" href="{{ route('login') }}">Login</a>
                    @endif
                @endauth

        </header>

        <section id="content">
            @yield('content')
        </section>

        <section class="siteLicence">
            <p> © 2025 JobLens. All rights reserved. </p>
        </section>
    </main>
</body>

</html>