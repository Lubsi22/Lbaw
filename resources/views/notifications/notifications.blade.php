@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/notifications.css') }}">
@endpush

@section('content')

<div class="notifications-page-wrapper">

    <div class="notifications-page-header">
        <div class="notifications-page-header-content">
            <h1>Notifications</h1>
        </div>
    </div>

    <div class="notifications-list">

        @foreach ($notifications as $notification)
        <div class="notifications-content-card" data-id="{{ $notification->idnotification }}">
            @php
            $href = route('notifications.detail', $notification->idnotification);
            @endphp
            <div class="notifications-title-card-row">
                <a href="{{ $href }}" style="text-decoration: none; color: inherit; flex: 1;">
                    <h3>{{ $notification->content }}</h3>
                </a>
                <img src="/images/Eliminate.png" alt="Eliminate" class="eliminate-icon" style="cursor: pointer;">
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
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const container = document.querySelector('.notifications-list');

        document.querySelectorAll('.notifications-content-card').forEach(card => {
            const id = card.dataset.id;
            if (sessionStorage.getItem('notification_read_' + id)) {
                const icon = card.querySelector('.notification-icon');
                if (icon) icon.src = '/images/read.png';
            }
        });

        const userId = {
            {
                auth() - > id()
            }
        };

        Echo.private(`notifications.${userId}`)
            .listen('.new-notification', (e) => {
                const n = e.notification;
                const card = document.createElement('div');
                card.className = 'notifications-content-card';
                card.dataset.id = n.idnotification;

                card.innerHTML = `
                <div class="notifications-title-card-row">
                    <a href="/notifications/${n.idnotification}" style="text-decoration: none; color: inherit; flex: 1;">
                        <h3>${n.content}</h3>
                    </a>
                    <img src="/images/Eliminate.png" class="eliminate-icon" style="cursor:pointer">
                </div>
                <div class="notifications-content-card-row">
                    <p>${new Date(n.timestamp).toLocaleString()}</p>
                    <img src="/images/notRead.png" class="notification-icon" style="cursor:pointer">
                </div>
            `;
                container.prepend(card);
            });

        container.addEventListener('click', function(e) {

            const linkClicked = e.target.closest('a');

            if (linkClicked) {
                const card = linkClicked.closest('.notifications-content-card');
                const id = card.dataset.id;

                sessionStorage.setItem('notification_read_' + id, 'true');

                const icon = card.querySelector('.notification-icon');
                if (icon) icon.src = '/images/read.png';

                return;
            }

            if (e.target.classList.contains('notification-icon') ||
                e.target.classList.contains('eliminate-icon')) {
                e.preventDefault();
            }

            if (e.target.classList.contains('notification-icon')) {
                if (!e.target.src.includes('notRead.png')) return;

                const card = e.target.closest('.notifications-content-card');
                const id = card.dataset.id;

                sessionStorage.setItem('notification_read_' + id, 'true');

                fetch(`/notifications/${id}/mark-read`, {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            e.target.src = '/images/read.png';
                        }
                    });
                return;
            }

            if (e.target.classList.contains('eliminate-icon')) {
                const card = e.target.closest('.notifications-content-card');
                const id = card.dataset.id;

                fetch(`/notifications/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    })
                    .then(res => {
                        if (res.ok) {
                            card.remove();
                            sessionStorage.removeItem('notification_read_' + id);
                        }
                    });
            }
        });
    });
</script>
@endpush