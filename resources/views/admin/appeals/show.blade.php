@extends('layouts.admin')

@section('title', 'Appeal #' . $appeal->idAppeal)

@section('content')
<div style="margin-bottom: 1rem;">
    <a href="{{ url()->previous() }}" style="color: var(--text-light); text-decoration: none;">
        <i class="fas fa-arrow-left"></i> Back 
    </a>
</div>

<div class="profile-header">
    <div class="user-info">
        <h1>Appeal #{{ $appeal->idAppeal }}</h1>
        <div class="user-meta">
            <span>Created: {{ \Carbon\Carbon::parse($appeal->created_at)->toDayDateTimeString() }}</span>
        </div>
    </div>
    <div class="action-buttons">
        @if($appeal->status === 'pending')
            <form method="POST" action="{{ route('admin.appeals.accept', $appeal->idAppeal) }}">
                @csrf
                <button class="btn btn-approve"> <i class="fas fa-check"></i>Accept & Unblock</button>
            </form>
            <hr style="margin: 1rem 0; border: 0; border-top: 1px solid #fff;">
            <form method="POST" action="{{ route('admin.appeals.reject', $appeal->idAppeal) }}">
                @csrf
                <button class="btn btn-reject" > <i class="fas fa-times"> </i>Reject</button>
            </form>
        @elseif($appeal->status === 'accepted')
            <form action="{{ route('admin.appeals.destroy', $appeal->idAppeal) }}" method="POST" onsubmit="return confirm('Delete this report?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline btn-delete">
                    <i class="fas fa-trash"></i> Delete Accepted Appeal
                </button>
            </form>
        @else
            <form action="{{ route('admin.appeals.destroy', $appeal->idAppeal) }}" method="POST" onsubmit="return confirm('Delete this report?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline btn-delete">
                    <i class="fas fa-trash"></i> Delete Rejected Appeal
                </button>
            </form>
        @endif
    </div>
</div>

<div class="detail-grid">
    <div class="detail-card">
        <h3>Appeal Details</h3>
        <hr style="margin: 1rem 0; border: 0; border-top: 1px solid #eee;">

        <div class="field-group">
            <label>Status</label>
            <div class="field-value"> 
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

        <div class="field-group">
            <label>Email</label>
            <div class="field-value"> {{ $appeal->email }}</div>
        </div>

        <div class="field-group">
            <label>Full Message</label>
            <div style="background: #f9fafb; padding: 15px; border-radius: 6px; border: 1px solid #eee; line-height: 1.6;">
                {{ $appeal->message }}
            </div>
        </div>
    </div>
    <div class="detail-card">
        <h3>User Involved</h3>
        <hr style="margin: 1rem 0; border: 0; border-top: 1px solid #eee;">
        
        <div class="field-group">
            <label>User ID</label>
            <div class="field-value">#{{ $user->id }}</div>
        </div>

        <div class="field-group">
            <label>Name</label>
            <div class="field-value">{{ $user->name }}</div>
        </div>

        <div class="field-group">
            <label>Username</label>
            <div class="field-value">{{ $user->username }}</div>
        </div>

        <div class="field-group">
            <label>User Type</label>
            <div class="field-value">{{ $user->usertype }}</span></div>
        </div>

        <div style="margin-top: 2rem;">
            <a href="{{ url('/admin/users/' . $user->id) }}" class="btn btn-primary" style="width: 100%; display: flex; justify-content: center;">
                View User Information
            </a>
        </div>
    </div>
</div>
@endsection
