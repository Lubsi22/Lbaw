@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/notifications.css') }}">
@endpush

@section('content')

<div class="notifications-page-wrapper">

<div class="notifications-page-header">
        <div class="notifications-page-header-content">
            <h1>Notification Details</h1>
        </div>
    </div>

    <div class="notifications-content-card">
        <h3>{{ $notification->content }}</h3>
        <div class="notifications-content-card-row">
            <p>{{ $notification->timestamp }}</p>
            @if ($notification->isread)
                <img src="/images/read.png" alt="" id="mark-read-icon" style="cursor: pointer;">
            @else
                <img src="/images/notRead.png" alt="" id="mark-read-icon" style="cursor: pointer;">
            @endif
        </div>
    </div>

    <a href="{{ route('notifications.show') }}">Back to Notifications</a>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const icon = document.getElementById('mark-read-icon');
    icon.addEventListener('click', function() {
        fetch(`/notifications/{{ $notification->idnotification }}/mark-read`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            if (response.ok) {
                window.location.href = '{{ route("notifications.show") }}';
            } else {
                console.error('Failed to mark as read');
            }
        })
        .catch(error => console.error('Error:', error));
    });
});
</script>
@endpush