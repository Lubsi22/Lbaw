@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/ApplicationsTableJS.css') }}">
@endpush

@section('content')
<div class="js-app-container">
    
    <div class="js-interview-header">
        <h1 class="js-app-heading" style="margin-bottom: 0;">Interview Details</h1>
        <a href="{{ route('applications.show', ['view' => 'accepted']) }}" class="js-app-btn js-app-btn-secondary">
            &larr; Back to Applications
        </a>
    </div>

    <div class="js-interview-card">
        
        <div class="js-interview-section">
            <h2 class="js-interview-subtitle">Application Info</h2>
            
            <div class="js-interview-grid">
                <div class="js-info-item">
                    <span class="js-info-label">Job Title</span>
                    <a href="{{ route('job-offers.show', $application->jobOffer->idoffer) }}" class="js-info-value-link">
                        {{ $application->jobOffer->title }}
                    </a>
                </div>

                <div class="js-info-item">
                    <span class="js-info-label">Company</span>
                    <a href="{{ route('profile.show.other', $application->jobOffer->employer->user->id) }}" class="js-info-value-link">
                        {{ $application->jobOffer->employer->user->name }}
                    </a>
                </div>

                <div class="js-info-item">
                    <span class="js-info-label">Current Status</span>
                    <div>
                        <span class="js-app-badge js-app-badge-success">{{ $application->status }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="js-interview-separator"></div>

        <div class="js-interview-section">
            <h2 class="js-interview-subtitle">Schedule & Location</h2>
            
            <div class="js-interview-grid">
                <div class="js-info-item">
                    <span class="js-info-label">Date & Time</span>
                    @php
                        $interviewDate = $application->scheduledInterview->date;
                        if (is_string($interviewDate)) {
                            $dateTime = \Carbon\Carbon::parse($interviewDate);
                        } else {
                            $dateTime = $interviewDate;
                        }
                    @endphp
                    <span class="js-info-value-highlight">
                        {{ $dateTime->format('l, F j, Y') }}
                    </span>
                </div>

                <div class="js-info-item">
                    <span class="js-info-label">Location / Meeting URL</span>
                    @php
                        $location = $application->scheduledInterview->locationurl ?? $application->scheduledInterview->locationURL;
                    @endphp
                    
                    @if($location && filter_var($location, FILTER_VALIDATE_URL))
                        <a href="{{ $location }}" target="_blank" class="js-info-value-link js-link-external">
                            {{ $location }}
                        </a>
                    @elseif($location)
                        <span class="js-info-value">{{ $location }}</span>
                    @else
                        <span class="js-info-muted">No location specified yet.</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="js-interview-separator"></div>

        <div class="js-interview-section">
            <h2 class="js-interview-subtitle">Change Requests</h2>

            @if($application->scheduledInterview->changeRequests->isEmpty())
                <p class="js-info-muted">No change requests.</p>
            @else
                @foreach($application->scheduledInterview->changeRequests as $change)
                    <div class="js-change-request">
                        <div class="js-change-header">
                            <span class="js-change-status js-app-badge 
                                @if($change->status === 'Pending') js-app-badge-warning
                                @elseif($change->status === 'Accepted') js-app-badge-success
                                @else js-app-badge-danger @endif">
                                {{ $change->status }}
                            </span>
                            <span class="js-change-date">{{ $change->created_at->format('M j, Y') }}</span>
                        </div>

                        <div class="js-change-details">
                            <p><strong>Requested Date & Time:</strong> {{ $change->requested_date->format('l, F j, Y \a\t H:i') }}</p>
                            <p><strong>Requested Location:</strong> {{ $change->requested_location }}</p>
                        </div>

                        @if($change->status === 'Pending')
                            <div class="js-change-actions">
                                <form action="{{ route('change.request.accept', $change->id_change_request) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="js-app-btn js-app-btn-success">Accept</button>
                                </form>
                                <form action="{{ route('change.request.reject', $change->id_change_request) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="js-app-btn js-app-btn-danger">Reject</button>
                                </form>
                            </div>
                        @endif
                    </div>
                    @if(!$loop->last)
                        <hr class="js-change-separator">
                    @endif
                @endforeach
            @endif
        </div>

        <div class="js-interview-note">
            <strong>Note:</strong> Please ensure you are prepared and available at the scheduled time. If you need to reschedule, please contact the employer directly.
        </div>

    </div>
</div>
@endsection