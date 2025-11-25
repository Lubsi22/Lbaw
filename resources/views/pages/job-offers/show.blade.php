@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/profileE.css') }}">
@endpush

@section('content')
<div class="profilePage">
    <header class="profile-header">
        <h1>{{ $job_offer->title }}</h1>
    </header>

    <div class="profile-container">
        <div class="left-column">
            <section class="about-section">
                <h3>Tag</h3>
                <p>{{ $job_offer->tag }}</p>
            </section>

            <section class="about-section">
                <h3>Details</h3>
                <p>{{ $job_offer->details }}</p>
            </section>

            <section class="about-section">
                <h3>Company Context</h3>
                <p>{{ $job_offer->companycontext }}</p>
            </section>

            <section class="about-section">
                <h3>Description</h3>
                <p>{{ $job_offer->description }}</p>
            </section>
        </div>

        <div class="Mid-column">
            <section class="about-section">
                <h3>Requirements</h3>
                <ul>
                    @foreach($job_offer->listofrequirements ?? [] as $requirement)
                        <li>{{ $requirement }}</li>
                    @endforeach
                </ul>
            </section>

            <section class="about-section">
                <h3>Contacts</h3>
                <ul>
                    @foreach($job_offer->listofcontacts ?? [] as $contact)
                        <li>{{ $contact }}</li>
                    @endforeach
                </ul>
            </section>
        </div>

        <div class="right-column">
            <section class="about-section">
                <h3>Salary</h3>
                <p>{{ $job_offer->salary }}€</p>
            </section>

            <section class="about-section">
                <h3>Schedule</h3>
                <p>{{ $job_offer->schedule }}</p>
            </section>

            <section class="about-section">
                <h3>Dates</h3>
                <p><strong>Start:</strong> {{ $job_offer->startdate }}</p>
                <p><strong>End:</strong> {{ $job_offer->enddate }}</p>
            </section>

            @auth
                @if(auth()->user()->usertype === 'Employer' && auth()->user()->employer && auth()->user()->employer->idemployer == $job_offer->idemployer)
                    <form action="{{ route('job-offers.destroy', $job_offer->idoffer) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this job offer?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-btn">Delete Offer</button>
                    </form>

                @elseif(auth()->user()->usertype === 'Job Seeker')
                    
                    @php
                        // Check database directly within the view
                        $existingApp = \Illuminate\Support\Facades\DB::table('application')
                            ->where('idoffer', $job_offer->idoffer)
                            ->where('idjobseeker', auth()->user()->jobSeeker->idJobSeeker ?? auth()->user()->jobSeeker->id)
                            ->first();
                    @endphp

                    @if($existingApp)
                        <div class="application-status" style="text-align: center; margin-top: 15px;">
                            <p style="color: #2c3e50; font-weight: bold;">
                                You have already applied!
                            </p>
                            <p style="font-size: 0.8em; margin-bottom: 10px;">
                                To apply again, delete your old application.
                            </p>
                            
                            <form action="{{ route('applications.destroy', $existingApp->idapplication) }}" method="POST" onsubmit="return confirm('Are you sure? This will delete your current application.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn" style="background-color: #d9534f; width: 100%;">
                                    Delete Application
                                </button>
                            </form>
                        </div>

                    @else
                        <a href="{{ route('job-offers.apply.form', $job_offer->idoffer) }}" class="apply-btn">Apply</a>
                    @endif

                @endif
            @endauth
        </div>
    </div>
</div>
@endsection
