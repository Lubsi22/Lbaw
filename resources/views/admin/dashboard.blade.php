@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<header>
    <h1>Overview</h1>
</header>

<div class="stats-grid">
    <a class="stat-card" href="{{ url('/admin/users') }}" style="text-decoration: none; color: inherit;">
        <h3>Total Users</h3>
        <div class="number">{{ $stats['total_users'] }}</div>
    </a>
    <a class="stat-card" href="{{ url('/admin/admins') }}" style="text-decoration: none; color: inherit;">
        <h3>Total Admins</h3>
        <div class="number">{{ $stats['total_admins'] }}</div>
    </a>

    <a class="stat-card" href="{{ url('/admin/reports') }}" style="text-decoration: none; color: inherit;">
        <h3>Pending Reports</h3>
        <div class="number" style="color: var(--danger)">{{ $stats['pending_reports'] }}</div>
    </a>

    <a class="stat-card" href="{{ url('/admin/jobs') }}" style="text-decoration: none; color: inherit;">
        <h3>Active Job Offers</h3>
        <div class="number">{{ $stats['active_offers'] }}</div>
    </a>

    <a class="stat-card" href="{{ url('/admin/jobs') }}" style="text-decoration: none; color: inherit;">
        <h3>Pending Job Offers</h3>
        <div class="number">{{ $stats['pending_offers'] }}</div>
    </a>

    <a class="stat-card" href="{{ url('/admin/jobs') }}" style="text-decoration: none; color: inherit;">
        <h3>Rejected Job Offers</h3>
        <div class="number" style="color: var(--danger)">{{ $stats['rejected_offers'] }}</div>
    </a>

    <a class="stat-card" href="{{ url('/admin/jobs') }}" style="text-decoration: none; color: inherit;">
        <h3>Closed Job Offers</h3>
        <div class="number">{{ $stats['closed_offers'] }}</div>
        <a class="stat-card" href="{{ route('admin.appeals.index') }}" style="text-decoration: none; color: inherit;">
            <h3>Appeal Unblocks</h3>
            <div class="number" style="color: var(--danger)">{{ $stats['pending_appeals'] }}</div>
        </a>
</div>
@endsection