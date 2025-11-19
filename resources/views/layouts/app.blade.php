<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Laravel'))</title>

        <!-- Styles -->
        <link rel="stylesheet" href="{{ asset('css/milligram.css') }}">
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <link rel="stylesheet" href="{{ asset('css/LoginPage.css') }}">
        <link rel="stylesheet" href="{{ asset('css/topbar.css') }}">
        @stack('styles')

        <!-- Scripts -->
        <script src="{{ asset('js/app.js') }}" defer></script>
        @stack('scripts')
    </head>
    <body>
        <main>
            <header class="topbar">
                <div class="logo">
                    <a href="{{ route('cards.index') }}">JobLens</a>
                </div>
                
                <nav class="menu">
                    <a href="#">Dashboard</a>
                    <a href="#">Jobs</a>
                    <a href="#">Favorites</a>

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
                @auth
                    <a class="button" href="{{ url('/logout') }}"> Logout </a> <span>{{ Auth::user()->name }}</span>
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