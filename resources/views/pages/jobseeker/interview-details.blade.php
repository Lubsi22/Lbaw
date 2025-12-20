@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/ApplicationsTableJS.css') }}">
@endpush

@section('content')
<div class="js-app-container">
    
    <div class="js-interview-header">
        <h1 class="js-app-heading" style="margin-bottom: 0;">Interview Details</h1>
        <a href="{{ route('jobseeker.applications', ['view' => 'accepted']) }}" class="js-app-btn js-app-btn-secondary">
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

        <div class="js-interview-note">
            <strong>Note:</strong> Please ensure you are prepared and available at the scheduled time. If you need to reschedule, please contact the employer directly.
        </div>

        <div class="js-interview-actions">
            @php
                $pendingChange = $application->scheduledInterview->changeRequests()->where('status', 'Pending')->first();
            @endphp
            @if(!$pendingChange)
                <a href="{{ route('interview.change.create', $application->idapplication) }}" class="js-app-btn js-app-btn-primary">
                    Request Time/Date Change
                </a>
            @else
                <span class="js-info-muted">Change request pending review.</span>
            @endif
        </div>

    </div>
</div>
@endsection