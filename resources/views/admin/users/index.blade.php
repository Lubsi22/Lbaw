@extends('layouts.admin')

@section('title', 'Manage Users')

@section('content')
<header>
    <h1>User Management</h1>
</header>

<div class="search-section-cards mt-4" style="display: flex; justify-content: center; margin-bottom: 20px;">
    <form action="{{ url('/admin/users') }}" method="GET" class="search-form" style="display: flex; align-items: center;">
        <div class="search-bar" style="background-color: white; display: flex; border-radius: 5px;">
            <input type="text" name="search" placeholder="Search users..." class="search-input" value="{{ request('search') }}">
        </div>
        <button type="submit" class="search-button" style="margin-left: 10px;">Search</button>
    </form>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Role</th>
                <th>Email</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>#{{ $user->id }}</td>
                <td>
                    <a href="{{ url('/admin/users/' . $user->id) }}" class="user-link">
                        {{ $user->name }}
                    </a>
                </td>
                <td>{{ $user->usertype ?? $user->userType ?? '' }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <span class="badge {{ (isset($user->userstatus) ? $user->userstatus : ($user->userStatus ?? '')) == 'Active' ? 'active' : 'blocked' }}">
                        {{ $user->userstatus ?? $user->userStatus ?? '' }}
                    </span>
                </td>
                <td>
                    <a href="{{ url('/admin/users/' . $user->id) }}" class="btn btn-outline">View</a>
                </td>
            </tr>@empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 30px; font-weight: bold; color: #777;">
                    No users found.
                </td>
            </tr>
            @endforelse
            @empty
            <tr>
                <td colspan="6" style="text-align: center;">No results found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection