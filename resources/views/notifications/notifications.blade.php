@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/notifications.css') }}">
@endpush

@section('content')

    <div class="js-app-container">

        <h1 class="js-app-heading">Notifications</h1>

        <div class="js-app-tabs-wrapper">
            <ul class="js-app-nav-tabs">
                <li class="js-app-nav-item">
                    <a class="js-app-nav-link {{ $view === 'unread' ? 'active' : '' }}"
                        href="{{ route('notifications.show', ['view' => 'unread']) }}">
                        Unread
                    </a>
                </li>

                <li class="js-app-nav-item">
                    <a class="js-app-nav-link {{ $view === 'read' ? 'active' : '' }}"
                        href="{{ route('notifications.show', ['view' => 'read']) }}">
                        Read
                    </a>
                </li>
            </ul>
        </div>

        @if ($notifications->isEmpty())
            <div class="js-app-empty-state">
                <p>No notifications found.</p>
            </div>
        @else
            <div class="js-app-table-wrapper">
                <table class="js-app-table">
                    <thead>
                        <tr>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Received At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($notifications as $notification)
                                    <tr class="js-app-row" data-id="{{ $notification->idnotification }}">

                                        <td>
                                            <a href="{{ route('notifications.detail', [
                                'id' => $notification->idnotification,
                                'view' => $view
                            ]) }}" class="js-app-link notification-link">
                                                {{ $notification->content }}
                                            </a>
                                        </td>

                                        <td>
                                            <span class="js-app-badge
                                                    {{ $notification->isread ? 'js-app-badge-success' : 'js-app-badge-info' }}">
                                                {{ $notification->isread ? 'Read' : 'Unread' }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ optional($notification->timestamp)->format('Y-m-d H:i') }}
                                        </td>

                                        <td>
                                            @if (!$notification->isread)
                                                <button type="button" class="js-app-btn js-app-btn-secondary js-mark-read"
                                                    data-id="{{ $notification->idnotification }}">
                                                    Mark as Read
                                                </button>
                                            @endif

                                            <button type="button" class="js-app-btn js-app-btn-danger js-delete"
                                                data-id="{{ $notification->idnotification }}">
                                                Delete
                                            </button>
                                        </td>

                                    </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>

    <script>
        const badge = document.querySelector('.notification-badge');

        function incrementBadge() {
            if (!badge) return;

            badge.textContent = parseInt(badge.textContent) + 1;
        }

        function decrementBadge() {
            if (!badge) return;

            const count = parseInt(badge.textContent) - 1;

            if (count <= 0) {
                badge.remove();
            } else {
                badge.textContent = count;
            }
        }

        document.addEventListener('DOMContentLoaded', () => {

        @if(auth()->check())
        const userId = {{ auth()->id() }};

        if (typeof Echo !== 'undefined') {
            Echo.private(`notifications.${userId}`)
                .listen('.new-notification', () => {
                    window.location.reload();
                });
        }
        @endif


        const table = document.querySelector('.js-app-table');
            if (!table) return;

            table.addEventListener('click', e => {

                if (e.target.classList.contains('js-mark-read')) {
                    const id = e.target.dataset.id;
                    const row = e.target.closest('tr');

                    fetch(`/notifications/${id}/mark-read`, {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN':
                                document.querySelector('meta[name="csrf-token"]').content
                        }
                    })
                        .then(res => res.json())
                        .then(data => {
                            if (!data.success) return;

                            row.remove();
                            decrementBadge();
                        });
                }

                if (e.target.classList.contains('js-delete')) {
                    const id = e.target.dataset.id;
                    const row = e.target.closest('tr');

                    fetch(`/notifications/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN':
                                document.querySelector('meta[name="csrf-token"]').content
                        }
                    }).then(res => {
                        if(res.ok){
                            row.remove();
                            decrementBadge();
                    }});
                }
            });
        });
    </script>

@endsection