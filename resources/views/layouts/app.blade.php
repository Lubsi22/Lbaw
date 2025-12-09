<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/LoginPage.css') }}">
    <link rel="stylesheet" href="{{ asset('css/RoleSelection.css') }}">
    <link rel="stylesheet" href="{{ asset('css/topbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/Register.css') }}">
    <link rel="stylesheet" href="{{ asset(path: 'css/Admin.css') }}">
    <link rel="stylesheet" href="{{ asset(path: 'css/Admin-auth.css') }}">

    <link rel="stylesheet" href="{{ asset('css/JobPostCreationForm.css') }}">

    @stack('styles')

    <script src="{{ asset('js/app.js') }}" defer></script>
    <script>
        function toggleDropdown() {
            const dropdown = document.getElementById('profileDropdown');
            // Adiciona verificação para evitar erros se o dropdown não existir
            if (dropdown) {
                dropdown.classList.toggle('show');
            }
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
    @php
        // Determine if we're currently inside the auth/register/login flow
        $isAuthFlow = request()->routeIs('login') || request()->routeIs('register') || request()->routeIs('register.form');
    @endphp

    <header class="topbar @auth auth @else guest @endauth @if(! $isAuthFlow) not-login @endif">
            <div class="logo">
                <a href="{{ route('pages.cards') }}">JobLens</a>
            </div>

            @auth
                {{-- Esta secção só é mostrada a utilizadores autenticados --}}
                <nav class="menu">
                    @if (Auth::user()->usertype === 'Job Seeker')
                        {{-- JOB SEEKER Navigation --}}
                        <a href="#">Dashboard (Seeker)</a>
                        <a href="{{ route('pages.cards') }}">Browse Jobs</a>
                        <a href="#">Favorites</a>
                    @elseif (Auth::user()->usertype === 'Employer')
                        {{-- EMPLOYER Navigation --}}
                        <a href="#">Dashboard (Employer)</a>
                        <a href="{{ route('job-offers.create') }}">Post New Job</a>
                        <a href="#">Applicants</a>
                    @endif

                    <a href="#">
                        <img class="messages" src="{{ asset('images/chat_bubble.png') }}">
                    </a>

                    <a href="#">
                        <img class="notifications" src="{{ asset('images/Bell.png') }}">
                    </a>

                    <div class="profile">
                        <a href="{{ route('profile.show') }}">
                            @if(Auth()->user()->profilepicturepath)
                                <img class="avatar" 
                                src="{{Storage::url(Auth()->user()->profilepicturepath) }}">
                            @else
                                <img class="avatar" 
                                src="{{asset('images/Profile_Icon.png') }}">
                            @endif
                        </a>
                        <img class="arrow" src="{{ asset('images/keyboard_arrow_down.png') }}" onclick="toggleDropdown()">
                        
                        <div class="dropdown" id="profileDropdown">
                            <a class="button" href="{{ url('/logout') }}"> Logout </a>
                            <form action="{{ route('deleteAccount') }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to deactivate your account?')">
                                @csrf
                                @method('DELETE')
                                <button class="button" type="submit">
                                    Delete Account
                                </button>
                            </form>
                        </div>
                    </div>
                </nav>
                
            
                @else
                    <nav class="menu">
                            {{-- Simple navigation for guests --}}
                            <a href="{{ url('/admin/login') }}">Admin Login</a>
                            <a href="{{ route('pages.cards') }}">Browse Jobs</a>
                            <a href="{{ route('info') }}#about-us">About Us</a>
                            <a href="{{ route('info') }}#contacts">Contact Us</a>
                    </nav>    
                    @php
                        $isAuthFlow = request()->routeIs('login') || 
                                    request()->routeIs('register') || 
                                    request()->routeIs('register.form');
                    @endphp
                    @if (!$isAuthFlow)
                        <div class = "Login-button">
                            <a class="button" href="{{ route('login') }}">Login</a>
                        </div>
                    @endif
                @endauth

    </header>

    <section id="content">
        @yield('content')
    </section>

    <footer class="siteLicence">
        <p> © 2025 JobLens. All rights reserved. </p>

        <div id="footerLinks" class="hidden-footer">
            <a href="{{ route('info') }}#about-us">About Us</a>
            <a href="{{ route('info') }}#main-features">Main Features</a>
            <a href="{{ route('info') }}#contacts">Contact Us</a>
        </div>
    </footer>
    </main>
</body>
</html>