@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/JobDetails.css') }}">
@endpush

@section('content')
<div class="profilePage">

    <a href="{{ route('job-offers.index') }}" class="back-link">
        <svg viewBox="0 0 24 24">
            <path d="M19 12H5M12 19l-7-7 7-7" />
        </svg>
        Back to Jobs
    </a>

    <header class="profile-header">
        <h1>{{ $job_offer->title }}</h1>
        <div class="profile-header-meta">
            {{ $job_offer->tag }}
        </div>
    </header>

    <div class="profile-container">

        <div class="job-main-content">

            <section class="about-section">
                <h3>Description</h3>
                <p>{{ $job_offer->description }}</p>
            </section>

            <section class="about-section">
                <h3>Requirements</h3>
                <ul>
                    @foreach($job_offer->listofrequirements ?? [] as $requirement)
                    <li>{{ $requirement }}</li>
                    @endforeach
                </ul>
            </section>

            <section class="about-section">
                <h3>Company Context</h3>
                <p>{{ $job_offer->companycontext }}</p>
            </section>

            @if($job_offer->details)
            <section class="about-section">
                <h3>Additional Details</h3>
                <p>{{ $job_offer->details }}</p>
            </section>
            @endif

        </div>

        <aside class="job-sidebar">

            <div class="sidebar-card">
                <h3>Job Overview</h3>

                <div class="info-row">
                    <span class="info-label">Salary</span>
                    <span class="info-value salary">{{ $job_offer->salary }}€</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Schedule</span>
                    <span class="info-value">{{ $job_offer->schedule }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Start Date</span>
                    <span class="info-value">{{ $job_offer->startdate }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">End Date</span>
                    <span class="info-value">{{ $job_offer->enddate }}</span>
                </div>
            </div>

            <div class="sidebar-card">
                <div class="action-group">

                    @auth
                    {{-- EMPLOYER VIEW --}}
                    @if(auth()->user()->usertype === 'Employer' && auth()->user()->employer && auth()->user()->employer->idemployer == $job_offer->idemployer)

                    <a href="{{ route('job-offers.edit', $job_offer->idoffer) }}" class="edit-btn">
                        Edit Offer
                    </a>

                    @if($job_offer->isactive)
                    <form action="{{ route('job-offers.close', $job_offer->idoffer) }}" method="POST" onsubmit="return confirm('Are you sure you want to close this job offer?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="danger-btn">Close Offer</button>
                    </form>
                    @endif

                    <form action="{{ route('job-offers.destroy', $job_offer->idoffer) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this job offer?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="danger-btn">Delete Offer</button>
                    </form>

                    {{-- JOB SEEKER VIEW --}}
                    @elseif(auth()->user()->usertype === 'Job Seeker' && auth()->user()->jobSeeker)
                    @php
                    $existingApp = \App\Models\Application::where('idoffer', $job_offer->idoffer)
                    ->where('idjobseeker', auth()->user()->jobSeeker->idjobseeker)
                    ->first();
                    @endphp

                    @if($existingApp)
                    <div class="status-box">
                        <p class="status-text">You have applied</p>
                        <p style="font-size: 0.9rem; margin-bottom: 0.5rem;">
                            Status: <strong>{{ $existingApp->status }}</strong>
                        </p>

                        <form action="{{ route('applications.destroy', $existingApp->idapplication) }}" method="POST" onsubmit="return confirm('Are you sure? This will withdraw your application.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="danger-btn" style="background: transparent; color: #b91c1c; border: 1px solid #fecaca;">
                                Withdraw Application
                            </button>
                        </form>
                    </div>
                    @else
                    @if($job_offer->enddate > now() && $job_offer->isactive)
                    <a href="{{ route('job-offers.apply', $job_offer->idoffer) }}" class="apply-btn">
                        Apply Now
                    </a>
                    @else
                    <div class="status-box" style="background-color: #f3f4f6; border-color: #e5e7eb;">
                        <p style="color: #6b7280; margin: 0;">Applications Closed</p>
                    </div>
                    @endif
                    @endif
                    @endif
                    @endauth

                    @guest
                    <a href="{{ route('login') }}" class="edit-btn">Login to Apply</a>
                    @endguest

                </div>
            </div>

            @if(!empty($job_offer->listofcontacts))
            <div class="sidebar-card">
                <h3>Contacts</h3>
                <ul>
                    @foreach($job_offer->listofcontacts as $contact)
                    <li>{{ $contact }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

        </aside>

    </div>
</div>
@endsection