@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/ApplicationsTableJS.css') }}">
@endpush

@section('content')
<div class="js-app-container">

    <div class="js-interview-header">
        <h1 class="js-app-heading" style="margin-bottom: 0;">Request Interview Change</h1>
        <a href="{{ route('jobseeker.applications.interview', $application->idapplication) }}" class="js-app-btn js-app-btn-secondary">
            &larr; Back to Interview Details
        </a>
    </div>

    <div class="js-interview-card">

        <div class="js-interview-section">
            <h2 class="js-interview-subtitle">Current Interview Details</h2>

            <div class="js-interview-grid">
                <div class="js-info-item">
                    <span class="js-info-label">Job Title</span>
                    <span class="js-info-value">{{ $application->jobOffer->title }}</span>
                </div>

                <div class="js-info-item">
                    <span class="js-info-label">Current Date & Time</span>
                    @php
                        $interviewDate = $application->scheduledInterview->date;
                        if (is_string($interviewDate)) {
                            $dateTime = \Carbon\Carbon::parse($interviewDate);
                        } else {
                            $dateTime = $interviewDate;
                        }
                    @endphp
                    <span class="js-info-value">{{ $dateTime->format('l, F j, Y \a\t H:i') }}</span>
                </div>

                <div class="js-info-item">
                    <span class="js-info-label">Current Location</span>
                    <span class="js-info-value">{{ $application->scheduledInterview->locationurl ?? $application->scheduledInterview->locationURL }}</span>
                </div>
            </div>
        </div>

        <div class="js-interview-separator"></div>

        <div class="js-interview-section">
            <h2 class="js-interview-subtitle">Request New Schedule</h2>

            <form action="{{ route('interview.change.store', $application->idapplication) }}" method="POST" class="js-form">
                @csrf

                <div class="js-form-group">
                    <label for="requested_date" class="js-form-label">New Date</label>
                    <input type="date" id="requested_date" name="requested_date" class="js-form-input" required
                           min="{{ now()->addDay()->format('Y-m-d') }}">
                    @error('requested_date')
                        <span class="js-form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="js-form-group">
                    <label for="requested_time" class="js-form-label">New Time</label>
                    <input type="time" id="requested_time" name="requested_time" class="js-form-input" required>
                    @error('requested_time')
                        <span class="js-form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="js-form-group">
                    <label for="requested_location" class="js-form-label">New Location / Meeting URL</label>
                    <input type="text" id="requested_location" name="requested_location" class="js-form-input"
                           value="{{ old('requested_location', $application->scheduledInterview->locationurl ?? $application->scheduledInterview->locationURL) }}" required>
                    @error('requested_location')
                        <span class="js-form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="js-form-actions">
                    <button type="submit" class="js-app-btn js-app-btn-primary">Submit Request</button>
                    <a href="{{ route('jobseeker.applications.interview', $application->idapplication) }}" class="js-app-btn js-app-btn-secondary">Cancel</a>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection