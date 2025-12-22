@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/ApplicationFormPage.css') }}">
@endpush

@push('scripts')
<script>
    // Hide the error alert after 5 seconds
    setTimeout(function() {
        const alert = document.getElementById('error-alert');
        if (alert) {
            alert.style.display = 'none';
        }
    }, 5000);
</script>
@endpush

@section('content')

<div class="applications-page-wrapper">

    @if ($errors->any())
    <div class="alert alert-danger" id="error-alert">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('applications.accept', $application->idapplication) }}" method="POST">
        @csrf

        <div class="applications-form-group">
            <label for="date">Interview Date</label>
            <input type="date" name="date" class="form-control" required>
        </div>

        <div class="applications-form-group">
            <label for="time">Interview Time</label>
            <input type="time" name="time" class="form-control" required>
        </div>

        <div class="applications-form-group">
            <label>Interview Type</label>
            <div style="display: flex; gap: 20px; margin-bottom: 10px;">
                <label style="cursor: pointer;">
                    <input type="radio" name="interview_type" value="physical" checked onclick="toggleLocationInput('physical')">
                    In-Person (Location)
                </label>
                <label style="cursor: pointer;">
                    <input type="radio" name="interview_type" value="remote" onclick="toggleLocationInput('remote')">
                    Online (Meeting URL)
                </label>
            </div>
        </div>

        <div class="applications-form-group" id="container-physical">
            <x-location-input name="location_temp_physical" id="input-physical" />
        </div>

        <div class="applications-form-group" id="container-remote" style="display: none;">
            <label for="location_remote">Meeting Link</label>
            <input type="text"
                id="input-remote"
                class="form-control"
                placeholder="Paste Zoom / Teams / Google Meet link here">
        </div>

        <input type="hidden" name="locationurl" id="final-location-input">

        <button type="submit" class="btn btn-success">Confirm Acceptance</button>
    </form>


</div>

<script>
    function toggleLocationInput(type) {
        const physicalDiv = document.getElementById('container-physical');
        const remoteDiv = document.getElementById('container-remote');

        if (type === 'physical') {
            physicalDiv.style.display = 'block';
            remoteDiv.style.display = 'none';
        } else {
            physicalDiv.style.display = 'none';
            remoteDiv.style.display = 'block';
        }
    }

    document.querySelector('form').addEventListener('submit', function(e) {
        const type = document.querySelector('input[name="interview_type"]:checked').value;
        const finalInput = document.getElementById('final-location-input');

        if (type === 'physical') {
            const physicalInput = document.querySelector('[name="location_temp_physical"]');
            finalInput.value = physicalInput ? physicalInput.value : '';
        } else {
            finalInput.value = document.getElementById('input-remote').value;
        }
    });
</script>
@endsection