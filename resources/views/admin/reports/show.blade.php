@extends('layouts.admin')

@section('title', 'Report #' . $report->idreport)

@section('content')
<div style="margin-bottom: 1rem;">
    <a href="{{ url()->previous() }}" style="color: var(--text-light); text-decoration: none;">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="profile-header">
    <div class="user-info">
        <h1>Report #{{ $report->idreport }}: {{ $report->title ?? 'Untitled' }}</h1>
        <div class="user-meta">
            <span>Created: {{ \Carbon\Carbon::parse($report->timestamp)->toDayDateTimeString() }}</span>
        </div>
    </div>

    <div class="action-buttons">
        @if($report->idadmin)
            <form action="{{ route('reports.destroy', $report->idreport) }}" method="POST" onsubmit="return confirm('Delete this report?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline btn-delete">
                    <i class="fas fa-trash"></i> Delete Handled Report
                </button>
            </form>
        @else 
            <form action="{{ route('reports.claim', $report->idreport) }}" method="POST" onsubmit="return confirm('Dismiss this report?');">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-outline">
                    <i class="fas fa-check"></i> Mark as Resolved
                </button>
            </form>
        @endif
    </div>
</div>

<div class="detail-grid">
    <div class="detail-card">
        <h3>Report Details</h3>
        <hr style="margin: 1rem 0; border: 0; border-top: 1px solid #eee;">

        <div class="field-group">
            <label>Subject / Title</label>
            <div class="field-value">{{ $report->title ?? 'No Title' }}</div>
        </div>

        <div class="field-group">
            <label>Full Comment / Description</label>
            <div style="background: #f9fafb; padding: 15px; border-radius: 6px; border: 1px solid #eee; line-height: 1.6;">
                {{ $report->comment }}
            </div>
        </div>

        @if($report->jobOffer)
        <div class="field-group">
            <label>Related Job Offer</label>
            <div class="field-value">
                <a href="{{ url('/admin/jobs/' . $report->jobOffer->idoffer) }}" style="color: var(--primary); font-weight: bold;">
                    {{ $report->jobOffer->title }}
                </a>
            </div>
        </div>
        @endif
    </div>

    @php
        $targetUser = $report->user ?? $report->jobOffer->employer->user ?? null;
    @endphp

    <div class="detail-card">
        <h3>User Involved</h3>
        <hr style="margin: 1rem 0; border: 0; border-top: 1px solid #eee;">
        
        @if($targetUser)
            <div class="field-group">
                <label>Name</label>
                <div class="field-value">{{ $targetUser->name }}</div>
            </div>

            <div class="field-group">
                <label>User ID</label>
                <div class="field-value">#{{ $targetUser->id }}</div>
            </div>

            <div class="field-group">
                <label>User Type</label>
                <div class="field-value"><span class="badge">{{ $targetUser->usertype }}</span></div>
            </div>

            <div class="field-group">
                <label>Email</label>
                <div class="field-value">{{ $targetUser->email }}</div>
            </div>

            <div style="margin-top: 2rem;">
                <a href="{{ url('/admin/users/' . $targetUser->id) }}" class="btn btn-primary" style="width: 100%; display: flex; justify-content: center;">
                    View User Information
                </a>
            </div>
        @else
            <p style="color: #777; font-style: italic;">No user information available.</p>
        @endif
    </div>
</div>
@endsection