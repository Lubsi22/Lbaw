@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/profileE.css') }}">
@endpush

@section('content')
<div class="profilePage">
    <div class="profile-container">
        <h2 class="warning">Application Warning</h2>
        <p class="warning-message">
            You have already applied to this job offer. <br>
            If you make another application, the old one will be deleted.
        </p>
        
        <p class="warning-question"><strong>Are you sure you want to continue?</strong></p>

        <div class="form-navigation" >
            <a href="{{ route('job-offers.show', $id) }}" class="cancel-btn">
                No, cancel
            </a>
            <a href="{{ route('job-offers.applyForm', ['id' => $id, 'continue' => 'true']) }}" class="continue-btn">
                Yes, continue
            </a>
        </div>
    </div>
</div>
@endsection