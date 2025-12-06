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
    <div class = "notifications-content-card">
            <h3>{{ $notification->content }}</h3>
            <div class = "notifications-content-card-row">
                <p>{{ $notification->timestamp }}</p>
                @if ($notification->isread)
                    <img src="/images/read.png" alt="">
                @else
                    <img src="/images/notRead.png" alt="">
                @endif
            </div>

    </div>

@endforeach

</div>
@endsection