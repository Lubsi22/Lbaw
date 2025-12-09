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
            <h3>{{ $notification->content }}</h3>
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
                    card.remove();
                }
            })
            .catch(error => console.error('Error:', error));
        });
    });
});
</script>
@endpush