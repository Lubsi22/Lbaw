@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<header>
    <h1>Overview</h1>
</header>

<div class="stats-grid">
    <a class="stat-card" href="{{ url('/admin/users?userstatus=Active') }}" style="text-decoration: none; color: inherit;">
        <h3>Total Active Users</h3>
        <div class="number">{{ $stats['total_users'] }}</div>
    </a>
    <a class="stat-card" href="{{ url('/admin/users?userstatus=Blocked') }}" style="text-decoration: none; color: inherit;">
        <h3>Total Blocked Users</h3>
        <div class="number">{{ $stats['total_blocked'] }}</div>
    </a>
    <a class="stat-card" href="{{ url('/admin/admins') }}" style="text-decoration: none; color: inherit;">
        <h3>Total Admins</h3>
        <div class="number">{{ $stats['total_admins'] }}</div>
    </a>
    <a class="stat-card" href="{{ url('/admin/reports?status=pending') }}" style="text-decoration: none; color: inherit;">
        <h3>Pending Reports</h3>
        <div class="number" style="color: var(--danger)">{{ $stats['pending_reports'] }}</div>
    </a>

    <a class="stat-card" href="{{ url('/admin/jobs?jobofferstatus=active') }}" style="text-decoration: none; color: inherit;">
        <h3>Active Job Offers</h3>
        <div class="number">{{ $stats['active_offers'] }}</div>
    </a>

    <a class="stat-card" href="{{ url('/admin/jobs?jobofferstatus=pending') }}" style="text-decoration: none; color: inherit;">
        <h3>Pending Job Offers</h3>
        <div class="number">{{ $stats['pending_offers'] }}</div>
    </a>

    <a class="stat-card" href="{{ url('/admin/jobs?jobofferstatus=rejected') }}" style="text-decoration: none; color: inherit;">
        <h3>Rejected Job Offers</h3>
        <div class="number" style="color: var(--danger)">{{ $stats['rejected_offers'] }}</div>
    </a>

    <a class="stat-card" href="{{ url('/admin/jobs?jobofferstatus=closed') }}" style="text-decoration: none; color: inherit;">
        <h3>Closed Job Offers</h3>
        <div class="number">{{ $stats['closed_offers'] }}</div> 
    </a>

    <a class="stat-card" href="#" style="text-decoration: none; color: inherit;">
        <h3>Appeal Unblocks</h3>
        <div class="number" style="color: var(--danger)">{{ $stats['pending_appeals'] }}</div>
    </a>
</div>
@endsection