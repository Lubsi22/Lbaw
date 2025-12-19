@extends('layouts.admin')

@section('title', 'Admin Accounts')

@section('content')

<header class="admin-header">
    <h1>Admin Accounts</h1>
    <a class="btn open-create-trigger btn-new-admin" href="#">
        <i class="fas fa-plus"></i> Create New Admin
    </a>
</header>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>E-mail</th>
            </tr> 
        </thead>
        <tbody>
            @forelse($admins as $admin)
            <tr>
                <td>#{{ $admin->idadmin }}</td>
                <td>{{ $admin->username }}</td>
                <td>{{ $admin->email }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" style="text-align: center;">No admin accounts found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@include('admin.admins.form')

@endsection