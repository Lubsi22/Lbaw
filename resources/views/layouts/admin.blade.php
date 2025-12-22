<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Panel')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/milligram.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/LoginPage.css') }}">
    <link rel="stylesheet" href="{{ asset('css/Admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    @stack('styles')
    <script>
        document.body.style.display = 'none';
        window.addEventListener('load', function() {
            document.body.style.display = 'block';
        });
    </script>
</head>

<body>

    <div id="admin-container">

        <nav class="admin-sidebar">
            <div class="logo">
                <i class="fas fa-shield-alt"></i> Admin
            </div>
            <ul class="nav-links">
                <li><a href="{{ url('/admin/dashboard') }}" class="{{ Request::is('admin/dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="{{ url('/admin/admins') }}" class="{{ Request::is('admin/admins') ? 'active' : '' }}"><i class="fas fa-user-gear"></i> Admins</a></li>
                <li><a href="{{ url('/admin/users') }}" class="{{ Request::is('admin/users*') ? 'active' : '' }}"><i class="fas fa-users"></i> Users</a></li>
                <li><a href="{{ url('/admin/jobs') }}" class="{{ Request::is('admin/jobs*') ? 'active' : '' }}"><i class="fas fa-briefcase"></i> Job Postings</a></li>
                <li><a href="{{ url('/admin/reports') }}" class="{{ Request::is('admin/reports*') ? 'active' : '' }}"><i class="fas fa-flag"></i> Reports</a></li>
                <li><a href="{{ route('admin.appeals.index') }}" class="{{ Request::is('admin/appeals*') ? 'active' : '' }}"><i class="fas fa-trash"></i>Appeal Unblocks</a></li>
                <li>
                    <form action="{{ route('logout') }}" method="GET">
                        @csrf
                        <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
                    </form>
                </li>
            </ul>
        </nav>

        <main class="admin-content">
            @if(session('success'))
            <div class="admin-alert">
                {{ session('success') }}
            </div>
            @endif

            @yield('content')
        </main>

    </div>
</body>

</html>