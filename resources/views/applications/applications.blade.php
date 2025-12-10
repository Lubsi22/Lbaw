@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/ApplicationPage.css') }}">
@endpush

@section('content')

<div class = "applications-page-wrapper">

<div class="applications-page-header">
        <div class="applications-page-header-content">
            <h1>Applications</h1>
        </div>
    </div>


@foreach ($applications as $application)
    <div class = "applications-content-card">
        <a href="{{route('job-offers.show', $application->idoffer)}}">
            <h3>{{ $application->briefdescription }}</h3>
        </a>
        <a href="{{ route('profile.show.other', $application->idjobseeker) }}">
            <h4>{{ $application->jobseeker->user->name }}</h3>
        </a>
        <div class = "applications-content-card-row">
            <p>{{ $application->timestamp }}</p>
            <div class="application-buttons">
                @if ($application->status == 'Rejected')
                    <span class="status-label rejected">Rejected</span>
                @elseif ($application->status == 'Accepted')
                    <span class="status-label accepted">Accepted</span>
                @else
                    <a href="{{ route('applications.accept.form', $application->idapplication) }}" class="status-btn accept">
                        Accept
                    </a>

                    <form action="{{ route('applications.reject', $application->idapplication) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="status-btn reject">
                            Reject
                        </button>
                    </form>
                @endif
            </div>
            
        </div>

    </div>

@endforeach

</div>
@endsection