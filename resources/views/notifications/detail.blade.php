@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/notifications.css') }}">
@endpush

@php
    $returnView = request('view', 'unread');
@endphp

@section('content')

<div class="js-app-container">

    <h1 class="js-app-heading">Notification Details</h1>

    <div class="js-app-table-wrapper">
        <div class="js-app-card">

            <div class="js-app-detail-row">
                <span class="js-app-detail-label">Message</span>
                <p class="js-app-detail-value">
                    {{ $notification->content }}
                </p>
            </div>

            <div class="js-app-detail-row">
                <span class="js-app-detail-label">Received At</span>
                <span class="js-app-detail-value">
                    {{ optional($notification->timestamp)->format('Y-m-d H:i') }}
                </span>
            </div>

            <div class="js-app-detail-actions">
                @if (!$notification->isread)
                    <button type="button"
                            class="js-app-btn js-app-btn-primary"
                            id="mark-read-btn">
                        Mark as Read
                    </button>
                @endif

                <a href="{{ route('notifications.show', ['view' => $returnView]) }}"
                   class="js-app-btn js-app-btn-secondary">
                    Back to Notifications
                </a>
            </div>

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('mark-read-btn');
    if (!btn) return;

    btn.addEventListener('click', () => {
        fetch(`/notifications/{{ $notification->idnotification }}/mark-read`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN':
                    document.querySelector('meta[name="csrf-token"]').content
            }
        }).then(res => {
            if (res.ok) {
                window.location.href =
                    "{{ route('notifications.show', ['view' => 'read']) }}";
            }
        });
    });
});
</script>

@endsection
