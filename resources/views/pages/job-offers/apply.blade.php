@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/Application.css') }}">
@endpush

@section('content')
<div class="applyPage">
    <div class="applicationPage" id="application">
        <h2>Application to Job Offer: <br> {{ $jobOffer->title }}</h2>
    
        @if(session('error'))
            <p class="error">{{ session('error') }}</p>
        @endif

        @if($errors->any())
            <div class="errors">
                <ul>
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('job-offers.apply', $jobOffer->idOffer ?? $jobOffer->id ?? $jobOffer->idoffer) }}" enctype="multipart/form-data">
            @csrf

            <div class="field">
                <label for="motivation">Motivation / Description</label>
                <textarea id="motivation" name="motivation" rows="6" placeholder="Why are you applying?">{{ old('motivation') }}</textarea>
            </div>

            <div class="field">
                <label for="cv">Upload CV (PDF, DOC, DOCX)</label>
                <input id="cv" type="file" name="cv" accept=".pdf,.doc,.docx" required>
            </div>

            <div class="field">
                <div class="buttons-container">
                    <button type="button" class="cancel-btn" onclick="history.back()">Cancel</button>
                    <button type="submit" class="submit-btn">Submit Application</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection