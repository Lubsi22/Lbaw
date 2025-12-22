@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/ApplicationsTableJS.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endpush

@section('content')
<div class="js-app-container">
    <a href="{{ url()->previous() }}" style="color: var(--text-light); text-decoration: none;">
        <i class="fas fa-arrow-left"></i> Back
    </a>
    
    <div class="js-interview-header">
        <h1 class="js-app-heading">Interview Details</h1>
    </div>

    <div class="js-interview-content">
        <div class="js-interview-card">
            
            <div class="js-interview-section">
                <h2 class="js-interview-subtitle">Application Info</h2>
                
                <div class="js-interview-grid">
                    <div class="js-info-item">
                        <span class="js-info-label">Job Title</span>
                        @if($application->jobOffer)
                            <a href="{{ route('job-offers.show', $application->jobOffer->idoffer) }}" class="js-info-value-link">
                                {{ $application->jobOffer->title }}
                            </a>
                        @else
                            <span class="js-info-muted">Vaga não disponível</span>
                        @endif
                    </div>

                    <div class="js-info-item">
                        <span class="js-info-label">Company</span>
                        @if($application->jobOffer && $application->jobOffer->employer)
                            <a href="{{ route('profile.show.other', $application->jobOffer->employer->user->id) }}" class="js-info-value-link">
                                {{ $application->jobOffer->employer->user->name }}
                            </a>
                        @else
                            <span class="js-info-muted">N/A</span>
                        @endif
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
                @if($application->scheduledInterview)
                <div class="js-info-item">
                    <span class="js-info-label">Date & Time</span>
                    @php
                    $interviewDate = $application->scheduledInterview->date;
                    if ($interviewDate) {
                    $dateTime = is_string($interviewDate) ? \Carbon\Carbon::parse($interviewDate) : $interviewDate;
                    } else {
                    $dateTime = null;
                    }
                    @endphp

                    <span class="js-info-value-highlight">
                        {{ $dateTime ? $dateTime->format('l, F j, Y \a\t H:i') : 'Date not set' }}
                    </span>
                </div>

                    <div class="js-info-item">
                        <span class="js-info-label">Location / Meeting URL</span>
                        @php
                            $location = null;
                            if ($interview) {
                                $location = $interview->locationurl ?? $interview->locationURL ?? $interview->scheduledlocation;
                            }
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
                @else
                <div class="js-info-item" style="grid-column: span 2;">
                    <span class="js-info-label">Status</span>
                    <div style="color: #d9534f; font-weight: bold; margin-top: 5px;">
                        Error: Interview details missing from database.
                    </div>
                    <small style="color: #666;">
                        This application is marked as "Accepted", but the interview record was not found.
                    </small>
                </div>
                @endif
            </div>
        </div>

        <div class="js-interview-note">
            <strong>Note:</strong> Please ensure you are prepared and available at the scheduled time. If you need to reschedule, please contact the employer directly.
        </div>

    </div>
</div>
@endsection