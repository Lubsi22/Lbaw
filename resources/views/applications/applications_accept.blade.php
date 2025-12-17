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

<div class = "applications-page-wrapper">
    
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
            <label for="locationurl">Location</label>
            <input type="text" name="locationurl" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Confirm Acceptance</button>
</form>


</div>
@endsection