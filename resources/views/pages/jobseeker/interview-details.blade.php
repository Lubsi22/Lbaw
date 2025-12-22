@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/ApplicationsTableJS.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endpush

@section('content')
<div class="js-app-container">
    
    <div class="js-interview-header">
        <h1 class="js-app-heading" style="margin-bottom: 0;">Interview Details</h1>
        <a href="{{ route('jobseeker.applications', ['view' => 'accepted']) }}" class="js-app-btn js-app-btn-secondary">
            <i class="fas fa-arrow-left"></i>   Back to Applications
        </a>
    </div>

    <div class="js-interview-content">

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
                            {{ $dateTime->format('l, F j, Y \a\t H:i') }}
                        </span>
                    </div>

                    <div class="js-info-item">
                        <span class="js-info-label">Location / Meeting URL</span>
                        @php
                            $location = $application->scheduledInterview->locationurl ?? $application->scheduledInterview->locationURL;
                        @endphp
                        
                        @if($location && filter_var($location, FILTER_VALIDATE_URL))
                            <a href="{{ $location }}" target="_blank" class="js-info-value-link js-link-external">
                                <i class="fas fa-video"></i> Join Meeting
                            </a>
                            <div style="font-size: 0.85rem; color: #666; margin-top: 4px; word-break: break-all;">
                                {{ $location }}
                            </div>
                        @elseif($location)
                            <span class="js-info-value"><i class="fas fa-map-marker-alt"></i> {{ $location }}</span>
                        @else
                            <span class="js-info-muted">No location specified yet.</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="js-interview-section js-interview-full-width">
                <h2 class="js-interview-subtitle">Manage Interview</h2>

                <div class="js-interview-note" style="margin-bottom: 20px;">
                    <strong><i class="fas fa-info-circle"></i> Note:</strong> Please ensure you are prepared and available at the scheduled time. If the time or location doesn't work for you, you can request a change below.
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
                        <div class="alert alert-warning" style="display: inline-block; padding: 10px 20px; border-radius: 8px; background-color: #fff3cd; border: 1px solid #ffeeba; color: #856404;">
                            <i class="fas fa-clock"></i> You have a pending change request awaiting employer approval.
                        </div>
                    @endif
                </div>

                @if($application->scheduledInterview->changeRequests->isNotEmpty())
                    <div style="margin-top: 30px;">
                        <h3 style="font-size: 1.1rem; color: #4a5568; margin-bottom: 15px;">Request History</h3>
                        @foreach($application->scheduledInterview->changeRequests as $change)
                        <div class="js-change-request" style="background: #f8fafc; padding: 15px; border-radius: 8px; margin-bottom: 10px; border: 1px solid #e2e8f0;">
                            <div class="js-change-header" style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                                <span class="js-app-badge 
                                        @if($change->status === 'Pending') js-app-badge-warning
                                        @elseif($change->status === 'Accepted') js-app-badge-success
                                        @else js-app-badge-danger @endif">
                                    {{ $change->status }}
                                </span>
                                <span style="color: #718096; font-size: 0.9rem;">Requested: {{ $change->created_at->format('M j, Y') }}</span>
                            </div>
                            <div style="font-size: 0.95rem;">
                                Requested <strong>{{ $change->requested_date->format('M j, H:i') }}</strong> 
                                @if($change->requested_location) at {{ $change->requested_location }} @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div> </div> </div>
@endsection