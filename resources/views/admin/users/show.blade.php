@extends('layouts.admin')

@section('title', ($user->name ?? $user->username ?? 'User') . ' - Profile')

@section('content')
<div style="margin-bottom: 1rem;">
    <a href="{{ url()->previous() }}" style="color: var(--text-light); text-decoration: none;">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="profile-header">
    <div class="user-info">
        <h1>{{ $user->name ?? $user->username ?? 'User' }}</h1>
        <div class="user-meta">
            <span>@ {{ $user->username ?? $user->username ?? '' }}</span> •
            <span>{{ $user->userType ?? $user->usertype ?? '' }}</span> •
            @php
            $statusLabel = $user->userstatus;

            if ($user->userstatus === 'Active') {
                $badgeClass = 'active'; 
            } elseif ($user->userstatus === 'Blocked') {
                $badgeClass = 'blocked'; 
            } elseif ($user->userstatus === 'Deleted') {
                $badgeClass = 'closed';
            }
            @endphp
            <span class="badge {{ $badgeClass }}">
                {{ $statusLabel }}
            </span>
        </div>
    </div>

    <div class="action-buttons">
        @if(($user->userStatus ?? $user->userstatus ?? '') !== 'Deleted')
            @if(($user->userStatus ?? $user->userstatus ?? '') !== 'Blocked')
            <form action="{{ url('/admin/users/' . ($user->id ?? $user->ID ?? '') . '/block') }}" method="POST" onsubmit="return confirm('Block this user?');">
                @csrf
                @method('PATCH') <button type="submit" class="btn btn-block">
                    <i class="fas fa-ban"></i> Block User
                </button>
            </form>
            @else
            <form action="{{ url('/admin/users/' . ($user->id ?? $user->ID ?? '') . '/activate') }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn" style="background-color: #166534; color: white;">
                    <i class="fas fa-check"></i> Activate User
                </button>
            </form>
            @endif

            <a class="btn btn-outline open-edit-trigger" style="margin-bottom: 15px;" 
            href="#" data-id="{{ $user->id ?? $user->ID ?? '' }}" data-name="{{ $user->name ?? '' }}" data-username="{{ $user->username ?? '' }}">
                <i class="fas fa-pencil"></i> Edit
            </a>
            <form action="{{ url('/admin/users/' . ($user->id ?? $user->ID ?? '') ) }}" method="POST" onsubmit="return confirm('Delete permanently?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-delete">
                    <i class="fas fa-trash"></i> Delete User
                </button>
            </form>
            <a class="btn open-report-modal" style="margin-left:.5rem; background:#b45309; color:white;" href="#" data-id="{{ $user->id ?? $user->ID ?? '' }}">
                <i class="fas fa-flag"></i> Report
            </a>
        @endif
    </div>
</div>


<div class="detail-grid">
    <div class="detail-card">
        <h3>User Information</h3>
        <hr style="margin: 1rem 0; border: 0; border-top: 1px solid #eee;">

        <div class="field-group">
            <label>Email</label>
            <div class="field-value">{{ $user->email }}</div>
        </div>

        <div class="field-group">
            <label>Phone</label>
            <div class="field-value">{{ $user->phoneNumber ?? $user->phonenumber ?? $user->phone_number ?? '' }}</div>
        </div>
        <div class="field-group">
            <label>Location</label>
            <div class="field-value">{{ $user->location ?? $user->city ?? '' }}</div>
        </div>
    </div>
</div>
@endsection

@include('admin.reports.form')
@include('admin.users.form')