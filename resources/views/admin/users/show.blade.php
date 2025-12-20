@extends('layouts.admin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/ApplicationsTableJS.css') }}">
@endpush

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
            <form id="block-user-form"
                action="{{ url('/admin/users/' . ($user->id ?? $user->ID ?? '') . '/block') }}"
                method="POST">
                @csrf
                @method('PATCH')

                <button type="button"
                        class="btn btn-block"
                        onclick="openBlockUserModal()">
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
            <form id="delete-user-form"
                action="{{ url('/admin/users/' . ($user->id ?? $user->ID ?? '') ) }}"
                method="POST">
                @csrf
                @method('DELETE')

                <button type="button"
                        class="btn btn-delete"
                        onclick="openDeleteUserModal()">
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

<dialog id="js-block-user-modal" class="js-modal">
    <div class="js-modal-content">
        <h3 class="js-modal-title">Block User?</h3>

        <p class="js-modal-text">
            Are you sure you want to block this user?
            <br>
            They will no longer be able to access the platform.
        </p>

        <div class="js-modal-actions">
            <button type="button"
                    class="js-app-btn js-app-btn-secondary"
                    onclick="this.closest('dialog').close()">
                Cancel
            </button>

            <button type="button"
                    class="js-app-btn js-app-btn-danger"
                    onclick="confirmBlockUser()">
                Yes, Block
            </button>
        </div>
    </div>
</dialog>

<dialog id="js-delete-user-modal" class="js-modal">
    <div class="js-modal-content">
        <h3 class="js-modal-title">Delete User Permanently?</h3>

        <p class="js-modal-text">
            This action <strong>cannot be undone</strong>.
            <br>
            All user data will be permanently removed.
        </p>

        <div class="js-modal-actions">
            <button type="button"
                    class="js-app-btn js-app-btn-secondary"
                    onclick="this.closest('dialog').close()">
                Cancel
            </button>

            <button type="button"
                    class="js-app-btn js-app-btn-danger"
                    onclick="confirmDeleteUser()">
                Yes, Delete
            </button>
        </div>
    </div>
</dialog>

<script>

    const blockUserModal = document.getElementById('js-block-user-modal');
const deleteUserModal = document.getElementById('js-delete-user-modal');

function openBlockUserModal() {
    blockUserModal.showModal();
}

function confirmBlockUser() {
    document.getElementById('block-user-form').submit();
}

function openDeleteUserModal() {
    deleteUserModal.showModal();
}

function confirmDeleteUser() {
    document.getElementById('delete-user-form').submit();
}

document.querySelectorAll('.js-modal').forEach(modal => {
    modal.addEventListener('click', event => {
        if (event.target === modal) {
            modal.close();
        }
    });
});
</script>

@endsection

@include('admin.reports.form')
@include('admin.users.form')