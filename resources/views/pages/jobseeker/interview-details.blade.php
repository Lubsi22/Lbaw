@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/ApplicationsTableJS.css') }}">
@endpush

@section('content')
<div class="js-app-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 class="js-app-heading">Interview Details</h1>
        <a href="{{ route('jobseeker.applications', ['view' => 'accepted']) }}" class="js-app-btn js-app-btn-secondary">Back to Applications</a>
    </div>

    <div class="js-app-table-wrapper" style="padding: 2rem;">
        <div style="margin-bottom: 2rem;">
            <h2 style="color: #333; margin-bottom: 1rem;">Application Information</h2>
            <div style="display: grid; gap: 1rem;">
                <div>
                    <strong>Job Title:</strong> 
                    <a href="{{ route('job-offers.show', $application->jobOffer->idoffer) }}">{{ $application->jobOffer->title }}</a>
                </div>
                <div>
                    <strong>Company:</strong> 
                    <a href="{{ route('profile.show.other', $application->jobOffer->employer->user->id) }}">{{ $application->jobOffer->employer->user->name }}</a>
                </div>
                <div>
                    <strong>Status:</strong> 
                    <span class="js-app-badge js-app-badge-success">{{ $application->status }}</span>
                </div>
            </div>
        </div>

        <hr style="margin: 2rem 0; border: none; border-top: 1px solid #ddd;">

        <div>
            <h2 style="color: #333; margin-bottom: 1rem;">Interview Schedule</h2>
            <div style="display: grid; gap: 1rem;">
                <div>
                    <strong>Date:</strong>
                    @php
                        $interviewDate = $application->scheduledInterview->date;
                        // Handle both datetime string and timestamp
                        if (is_string($interviewDate)) {
                            $dateTime = \Carbon\Carbon::parse($interviewDate);
                        } else {
                            $dateTime = $interviewDate;
                        }
                    @endphp
                    <span style="font-size: 1.1rem; color: #2563eb;">{{ $dateTime->format('l, F j, Y') }}</span>
                </div>
                <div>
                    <strong>Location/URL:</strong>
                    @php
                        $location = $application->scheduledInterview->locationurl ?? $application->scheduledInterview->locationURL;
                    @endphp
                    @if($location && filter_var($location, FILTER_VALIDATE_URL))
                        <a href="{{ $location }}" target="_blank" style="color: #2563eb; text-decoration: underline;">
                            {{ $location }}
                        </a>
                    @elseif($location)
                        <span>{{ $location }}</span>
                    @else
                        <span style="color: #666;">No location specified</span>
                    @endif
                </div>
            </div>
        </div>

        <div style="margin-top: 2rem; padding: 1rem; background-color: #f0f9ff; border-left: 4px solid #2563eb; border-radius: 4px;">
            <p style="margin: 0; color: #1e40af;">
                <strong>Note:</strong> Please ensure you are prepared and available at the scheduled time. If you need to reschedule, contact the employer directly.
            </p>
        </div>
    </div>
</div>
@endsection
