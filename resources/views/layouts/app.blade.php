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
    <link rel="stylesheet" href="{{ asset(path: 'css/faceted-search.css') }}">
    <link rel="stylesheet" href="{{ asset('css/JobPostCreationForm.css') }}">

    @vite(['resources/js/app.js'])
    @stack('styles')
</head>

<body>
    <main>
        @php
            // Determine if we're currently inside the auth/register/login flow
            $isAuthFlow = request()->routeIs('login') || request()->routeIs('register') || request()->routeIs('register.form');
        @endphp

        <header class="topbar @auth auth @else guest @endauth @if(!$isAuthFlow) not-login @endif">
            <a class="logo" href="{{ route('pages.cards') }}">JobLens</a>

            @auth
                {{-- Esta secção só é mostrada a utilizadores autenticados --}}
                <nav class="menu">
                    @if (Auth::user()->usertype === 'Job Seeker')
                        {{-- JOB SEEKER Navigation --}}
                        <a href="{{ route('pages.cards') }}">Browse Jobs</a>
                        <a href="{{ route('jobseeker.applications') }}">My Applications</a>
                        <a href="{{ route('job-offers.favorites') }}">Favorites</a>
                    @elseif (Auth::user()->usertype === 'Employer')
                        {{-- EMPLOYER Navigation --}}
                        <a href="#">Dashboard</a>
                        <a href="{{ route('job-offers.create') }}">Post New Job</a>
                        <a href="{{ route('applications.show') }}">Applicants</a>
                    @endif

                    <a href="#">
                        <img class="messages" src="{{ asset('images/chat_bubble.png') }}">
                    </a>

                    <a href="{{ route('notifications.show') }}" class="notification-wrapper">
                        <img class="notifications" src="{{ asset('images/Bell.png') }}">

                        @if(($unreadNotificationsCount ?? 0) > 0)
                            <span class="notification-badge">
                                {{ $unreadNotificationsCount }}
                            </span>
                        @endif
                    </a>

                    <div class="profile">
                        <a href="{{ route('profile.show') }}">
                            @if(Auth()->user()->profilepicturepath)
                                <img class="avatar" src="{{Storage::url(Auth()->user()->profilepicturepath) }}">
                            @else
                                <img class="avatar" src="{{asset('images/Profile_Icon.png') }}">
                            @endif
                        </a>
                        <img class="arrow" src="{{ asset('images/keyboard_arrow_down.png') }}" onclick="toggleDropdown()">

                        <div class="dropdown" id="profileDropdown">
                            <a class="button" href="{{ url('/logout') }}"> Logout </a>
                            <form id="deleteAccountForm" action="{{ route('deleteAccount') }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="button" class="button" onclick="openConfirmModal({
                                        title: 'Delete Account',
                                        message: 'This action is <strong>irreversible</strong>. Do you want to continue?',
                                        onConfirm: () => document.getElementById('deleteAccountForm').submit()
                                    })">
                                    Delete Account
                                </button>
                            </form>
                        </div>
                    </div>
                </nav>
            @else
                <nav class="menu">
                    {{-- Simple navigation for guests --}}
                    <a href="{{ route('pages.cards') }}">Browse Jobs</a>
                    <a href="{{ route('info') }}#about-us">About Us</a>
                    <a href="{{ route('info') }}#contacts">Contact Us</a>
                    @if (!$isAuthFlow)
                        <div class="Login-button-container">
                            <a class="button shimmer-button" href="{{ route('login') }}">
                                <span>Login</span>
                                <div class="shimmer-wrapper">
                                    <div class="shimmer"></div>
                                </div>
                            </a>
                        </div>
                    @endif
                </nav>
            @endauth
        </header>

        <section id="content">
            @yield('content')
        </section>

        <footer class="siteLicence">
            <div id="footerLinks" class="hidden-footer">
                <a href="{{ route('info') }}#about-us">About Us</a>
                <a href="{{ route('info') }}#main-features">Main Features</a>
                <a href="{{ route('info') }}#contacts">Contact Us</a>
            </div>
            <p> © 2025 JobLens. All rights reserved. </p>
        </footer>
    </main>
    <div id="confirmModal" class="modal-overlay hidden">
        <div class="modal-box">
            <h2 id="confirmModalTitle">Confirm Action</h2>
            <p id="confirmModalMessage">Are you sure?</p>

            <div class="modal-actions">
                <button class="buttons" onclick="closeConfirmModal()">
                    Cancel
                </button>

                <button class="buttons" id="confirmModalConfirmBtn">
                    Confirm
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof Echo !== 'undefined') {
                Echo.private(`notifications.{{ auth()->id() }}`)
                    .listen('.new-notification', () => {
                        window.location.reload();
                    });
            }
        });


        function toggleDropdown() {
            const dropdown = document.getElementById('profileDropdown');
            if (dropdown) dropdown.classList.toggle('show');
        }

        window.onclick = function (event) {
            if (!event.target.matches('.arrow')) {
                document
                    .querySelectorAll('.dropdown.show')
                    .forEach(d => d.classList.remove('show'));
            }
        };

        let confirmActionCallback = null;

        function openConfirmModal({ title, message, onConfirm }) {
            document.getElementById('confirmModalTitle').textContent = title;
            document.getElementById('confirmModalMessage').innerHTML = message;

            confirmActionCallback = onConfirm;

            document.getElementById('confirmModalConfirmBtn').onclick = () => {
                if (confirmActionCallback) confirmActionCallback();
                closeConfirmModal();
            };

            document.getElementById('confirmModal').classList.remove('hidden');
        }

        function closeConfirmModal() {
            document.getElementById('confirmModal').classList.add('hidden');
            confirmActionCallback = null;
        }

        document.getElementById('confirmModal').addEventListener('click', e => {
            if (e.target.id === 'confirmModal') closeConfirmModal();
        });
    </script>

    @stack('scripts')
</body>

</html>