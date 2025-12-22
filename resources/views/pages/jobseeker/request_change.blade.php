@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/ApplicationsTableJS.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endpush

@section('content')
<div class="js-app-container">

    <div class="js-interview-header">
        <h1 class="js-app-heading" style="margin-bottom: 0;">Request Interview Change</h1>
        <a href="{{ route('jobseeker.applications.interview', $application->idapplication) }}" class="js-app-btn js-app-btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Interview Details
        </a>
    </div>

    <div class="js-interview-content">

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
                        <label class="js-form-label">Meeting Type</label>
                        <div style="display: flex; gap: 20px; margin-bottom: 10px;">
                            <label style="cursor: pointer;">
                                <input type="radio" name="location_type" value="online" checked onchange="toggleLocationInput('online')">
                                Online / Video Call
                            </label>
                            <label style="cursor: pointer;">
                                <input type="radio" name="location_type" value="physical" onchange="toggleLocationInput('physical')">
                                In-Person Location
                            </label>
                        </div>

                        <div id="js-input-online">
                            <input type="url"
                                name="requested_location"
                                class="js-form-input"
                                placeholder="https://zoom.us/j/..."
                                value="{{ old('requested_location') }}">
                            <small style="color: #666;">Enter the meeting link (Zoom, Teams, Google Meet, etc.)</small>
                        </div>

                        <div id="js-input-physical" style="display: none;">
                            <x-location-input name="requested_location" id="input-physical" />
                        </div>

                        @error('requested_location')
                        <span class="js-form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="js-form-actions" style="margin-top: 20px; display: flex; gap: 10px;">
                        <button type="submit" class="js-app-btn js-app-btn-primary">Submit Request</button>
                        <a href="{{ route('jobseeker.applications.interview', $application->idapplication) }}" class="js-app-btn js-app-btn-secondary" style="text-decoration: none;">Cancel</a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
    function toggleLocationInput(type) {
        const onlineDiv = document.getElementById('js-input-online');
        const physicalDiv = document.getElementById('js-input-physical');

        const onlineInput = onlineDiv.querySelector('input');
        const physicalInput = physicalDiv.querySelector('input');

        if (type === 'online') {
            onlineDiv.style.display = 'block';
            physicalDiv.style.display = 'none';

            if (onlineInput) onlineInput.disabled = false;
            if (physicalInput) physicalInput.disabled = true;
        } else {
            onlineDiv.style.display = 'none';
            physicalDiv.style.display = 'block';

            if (onlineInput) onlineInput.disabled = true;
            if (physicalInput) physicalInput.disabled = false;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const checkedRadio = document.querySelector('input[name="location_type"]:checked');
        if (checkedRadio) {
            toggleLocationInput(checkedRadio.value);
        }
    });
</script>
@endsection