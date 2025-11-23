<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- Styles -->
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <link rel="stylesheet" href="{{ asset('css/LoginPage.css') }}">
        <link rel="stylesheet" href="{{ asset('css/JobPostCreationForm.css') }}">
        <link rel="stylesheet" href="{{ asset('css/topbar.css') }}">
        @stack('styles')

        <!-- Scripts -->
        <script src="{{ asset('js/app.js') }}" defer></script>
        <script>
            function toggleDropdown() {
                const dropdown = document.getElementById('profileDropdown');
                dropdown.classList.toggle('show');
            }

            // Close the dropdown if clicked outside
            window.onclick = function(event) {
                if (!event.target.matches('.arrow')) {
                    const dropdowns = document.getElementsByClassName('dropdown');
                    for (let i = 0; i < dropdowns.length; i++) {
                        const openDropdown = dropdowns[i];
                        if (openDropdown.classList.contains('show')) {
                            openDropdown.classList.remove('show');
                        }
                    }
                }
            }
        </script>
        @stack('scripts')
    </head>
    <body>
        <main>
            <header class="topbar">
                <div class="logo">
                    <a href="{{ route('profile.show') }}">JobLens</a>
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
                        <a href="{{ url('/profile') }}">
                            <img class="avatar" src="{{ asset('images/Profile_Icon.png') }}">
                        </a>
                        <img class="arrow" src="{{ asset('images/keyboard_arrow_down.png') }}" onclick="toggleDropdown()">
                        @auth
                            <div class="dropdown" id="profileDropdown">
                                <a class="button" href="{{ url('/logout') }}"> Logout </a>
                            </div>
                        @endauth
                    </div>
            </header>

            <section id="content">
                @yield('content')
            </section>

            <footer class="siteLicence">
                <p> © 2025 JobLens. All rights reserved. </p>
            </footer>
        </main>
    </body>
</html>