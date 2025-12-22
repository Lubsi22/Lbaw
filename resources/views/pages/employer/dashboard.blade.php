@extends('layouts.app')

@push('styles')
<style>
    .text-highlight-primary {
        color: var(--primary-color) !important;
    }

    .text-highlight-danger {
        color: var(--danger-color) !important;
    }

    .dashboard-wrapper {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem 1rem;
        font-family: var(--font-main);
    }

    .dashboard-header {
        margin-bottom: 2rem;
        border-bottom: 1px solid #e5e7eb;
        padding-bottom: 1rem;
    }

    .dashboard-header h1 {
        font-size: 2rem;
        font-weight: 800;
        color: var(--logo-color);
        margin: 0;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
    }

    .stat-card {
        background: var(--white);
        border-radius: var(--radius-card);
        box-shadow: var(--shadow-card);
        padding: 2rem;
        text-decoration: none;
        color: var(--text-color);
        transition: transform 0.2s, box-shadow 0.2s;
        border: 1px solid rgba(0, 0, 0, 0.05);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
        box-sizing: border-box;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
    }

    .stat-card h3 {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-muted);
        margin: 0 0 1rem 0;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .stat-card .number {
        font-size: 3rem;
        font-weight: 800;
        color: var(--logo-color);
        line-height: 1;
    }

    .stat-card.create-new {
        background-color: #f8fafc;
        border: 2px dashed #cbd5e1;
        box-shadow: none;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .stat-card.create-new:hover {
        border-color: var(--primary-color);
        background-color: #f0f9ff;
        transform: translateY(-2px);
    }

    .create-icon {
        font-size: 3rem;
        color: var(--primary-color);
        margin-bottom: 0.5rem;
    }

    .create-text {
        font-weight: 700;
        color: var(--primary-color);
        font-size: 1.25rem;
    }
</style>
@endpush

@section('content')
<div class="dashboard-wrapper">
    <header class="dashboard-header">
        <h1>Employer Overview</h1>
    </header>

    <div class="stats-grid">

        {{-- 1. Create Job Post Card --}}
        <a class="stat-card create-new" href="{{ route('job-offers.create') }}">
            <div class="create-icon">+</div>
            <div class="create-text">Post a Job</div>
        </a>

        {{-- 2. Pending Applications --}}
        <a class="stat-card" href="{{ route('applications.show') }}">
            <h3>Pending Applications</h3>
            <div class="number {{ $stats['pending_applications'] > 0 ? 'text-highlight-primary' : '' }}">
                {{ $stats['pending_applications'] }}
            </div>
        </a>

        {{-- 3. Scheduled Interviews --}}
        <a class="stat-card" href="{{ route('applications.show', ['view' => 'accepted']) }}">
            <h3>Scheduled Interviews</h3>
            <div class="number">{{ $stats['scheduled_interviews'] }}</div>
        </a>

        {{-- 4. Pending Change Requests --}}
        <a class="stat-card" href="{{ route('applications.show', ['view' => 'accepted']) }}">
            <h3>Schedule Requests</h3>
            <div class="number {{ $stats['pending_changes'] > 0 ? 'text-highlight-danger' : '' }}">
                {{ $stats['pending_changes'] }}
            </div>
        </a>

        {{-- 5. Unread Notifications --}}
        <a class="stat-card" href="{{ route('notifications.show') }}">
            <h3>Unread Notifications</h3>
            <div class="number {{ $stats['unread_notifications'] > 0 ? 'text-highlight-danger' : '' }}">
                {{ $stats['unread_notifications'] }}
            </div>
        </a>

        {{-- 6. Active Jobs --}}
        <a class="stat-card" href="{{ route('employer.active-jobs') }}">
            <h3>Active Jobs</h3>
            <div class="number">{{ $stats['active_jobs'] }}</div>
        </a>

        {{-- 7. Total Views --}}
        <div class="stat-card" style="cursor: default; pointer-events: none;">
            <h3>Total Job Views</h3>
            <div class="number">{{ $stats['total_views'] ?? 0 }}</div>
        </div>

    </div>
</div>
@endsection