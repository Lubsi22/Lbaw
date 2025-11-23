@extends('layouts.admin')

@section('title', 'Manage Users')

@section('content')
<header>
    <h1>User Management</h1>
</header>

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
            @foreach($users as $user)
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
                    <a href="{{ url('/admin/users/' . $user->id) }}" style="color: var(--primary-color)">View</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection