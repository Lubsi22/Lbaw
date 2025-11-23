@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <header>
        <h1>Overview</h1>
    </header>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Users</h3>
            <div class="number">{{ $stats['total_users'] }}</div> 
        </div>
        <div class="stat-card">
            <h3>Active Job Offers</h3>
            <div class="number">{{ $stats['active_offers'] }}</div>
        </div>
        <div class="stat-card">
            <h3>Pending Reports</h3>
            <div class="number" style="color: var(--danger-color)">{{ $stats['pending_reports'] }}</div>
        </div>
    </div>
@endsection