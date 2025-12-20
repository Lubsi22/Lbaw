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
                <h3>Category</h3>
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
                    <a href="{{ route('job-offers.edit', $job_offer->idoffer) }}" class="edit-btn">Edit Offer</a>
                    @if($job_offer->isactive)
                    <form action="{{ route('job-offers.close', $job_offer->idoffer) }}" method="POST" onsubmit="return confirm('Are you sure you want to close this job offer?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="close-btn">Close Offer</button>
                    </form>
                    @endif
                    <form action="{{ route('job-offers.destroy', $job_offer->idoffer) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this job offer?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-btn">Delete Offer</button>
                    </form>

                @elseif(auth()->user()->usertype === 'Job Seeker' && auth()->user()->jobSeeker && auth()->user()->userstatus === 'Active')
                    
                    {{-- 
                        Best Practice: Logic like this belongs in the Controller, but for this file fix, 
                        we use the Model directly to ensure we get the correct Primary Key (idapplication).
                    --}}
                    @php
                        $existingApp = \App\Models\Application::where('idoffer', $job_offer->idoffer)
                            ->where('idjobseeker', auth()->user()->jobSeeker->idjobseeker)
                            ->first();
                    @endphp

                    @if($existingApp)
                        <div class="application-status">
                            <p class="already-applied">
                                You have already applied!
                            </p>
                            <p class="old-app">
                                Status: <strong>{{ $existingApp->status }}</strong> <br> If you want to apply again, <br> delete your old application.
                            </p>
                            <form action="{{ route('applications.destroy', $existingApp->idapplication) }}" method="POST" onsubmit="return confirm('Are you sure? This will withdraw your application.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn">
                                    Delete Application
                                </button>
                            </form>
                        </div>
                    @else
                        @if($job_offer->startdate <= now() && $job_offer->enddate > now() && $job_offer->isactive)
                            <a href="{{ route('job-offers.apply', $job_offer->idoffer) }}" class="apply-btn">Apply</a>
                        @else
                            <p>This job offer has expired and is no longer accepting applications.</p>
                        @endif
                    @endif

                @endif
            @endauth
        </div>
    </div>
</div>
@endsection
