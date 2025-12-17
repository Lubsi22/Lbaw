@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/notifications.css') }}">
@endpush

@section('content')

<div class = "notifications-page-wrapper">

<div class="notifications-page-header">
        <div class="notifications-page-header-content">
            <h1>Notifications</h1>
        </div>
    </div>


@foreach ($notifications as $notification)
    <div class="notifications-content-card" data-id="{{ $notification->idnotification }}">
            @php
                $href = route('notifications.detail', $notification->idnotification);
            @endphp
            <div class="notifications-title-card-row">
                <a href="{{ $href }}" style="text-decoration: none; color: inherit; flex: 1;"><h3>{{ $notification->content }}</h3></a>
                <img src="/images/Eliminate.png" alt="Eliminate" class="eliminate-icon" style="cursor: pointer;" onclick="event.stopPropagation();">
            </div>
            <div class="notifications-content-card-row">
                <p>{{ $notification->timestamp }}</p>
                @if ($notification->isread)
                    <img src="/images/read.png" alt="" class="notification-icon" style="cursor: pointer;">
                @else
                    <img src="/images/notRead.png" alt="" class="notification-icon" style="cursor: pointer;">
                @endif
            </div>

    </div>

@endforeach

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.notification-icon').forEach(function(icon) {
        icon.addEventListener('click', function() {
            if (icon.src.includes('notRead.png')) {
                const card = this.closest('.notifications-content-card');
                const notificationId = card.getAttribute('data-id');

                fetch(`/notifications/${notificationId}/mark-read`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        icon.src = '/images/read.png';
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        });
    });

    document.querySelectorAll('.eliminate-icon').forEach(function(icon) {
        icon.addEventListener('click', function() {
            const card = this.closest('.notifications-content-card');
            const notificationId = card.getAttribute('data-id');

            fetch(`/notifications/${notificationId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => {
                if (response.ok) {
                    card.remove();
                } else {
                    console.error('Failed to delete notification');
                }
            })
            .catch(error => console.error('Error:', error));
        });
    });
});
</script>
@endpush