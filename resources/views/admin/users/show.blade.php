@extends('layouts.admin')

@section('title', $user->name . ' - Profile')

@section('content')
    <div style="margin-bottom: 1rem;">
        <a href="{{ url('/admin/users') }}" style="color: var(--text-light); text-decoration: none;">
            <i class="fas fa-arrow-left"></i> Back to Users
        </a>
    </div>

    <div class="profile-header">
        <div class="user-info">
            <h1>{{ $user->name }}</h1>
            <div class="user-meta">
                <span>@ {{ $user->username }}</span> • 
                <span>{{ $user->userType }}</span> • 
                <span class="badge {{ $user->userStatus == 'Active' ? 'active' : 'blocked' }}">
                    {{ $user->userStatus }}
                </span>
            </div>
        </div>
        
        <div class="action-buttons">
            @if($user->userStatus !== 'Blocked')
                <form action="{{ url('/admin/users/' . $user->id . '/block') }}" method="POST" onsubmit="return confirm('Block this user?');">
                    @csrf
                    @method('PATCH') <button type="submit" class="btn btn-block">
                        <i class="fas fa-ban"></i> Block User
                    </button>
                </form>
            @else
                <form action="{{ url('/admin/users/' . $user->id . '/activate') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn" style="background-color: #166534; color: white;">
                        <i class="fas fa-check"></i> Activate User
                    </button>
                </form>
            @endif

            <form action="{{ url('/admin/users/' . $user->id) }}" method="POST" onsubmit="return confirm('Delete permanently?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-delete">
                    <i class="fas fa-trash"></i> Delete User
                </button>
            </form>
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
                <div class="field-value">{{ $user->phoneNumber }}</div>
            </div>
             <div class="field-group">
                <label>Location</label>
                <div class="field-value">{{ $user->location }}</div>
            </div>
        </div>
    </div>
@endsection