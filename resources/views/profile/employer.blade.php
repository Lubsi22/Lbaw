@extends('layouts.app')

@push('styles')

<link rel="stylesheet" href="{{ asset('css/profileE.css') }}">

@endpush


@section('content')
<div class="profilePage">
    <header class="profile-header">
        <h1>Profile</h1>
    </header>

    <div class="profile-container">
        <div class="left-column">
            <div class="profile-card">
                @if($profileP)
                    <img class="avatar" 
                    src="{{Storage::url($profileP) }}">
                @else
                    <img class="avatar" 
                    src="{{asset('images/Profile_Icon') }}">
                @endif
                <div class="profile-text-container">
                    <h2 class="name">{{ $user->name ?? 'Name' }}</h2>
                    <p class="username">@ {{ $user->username ?? 'Username' }}</p>
                    <div class="basic-info">
                        <span>| {{ $user->location ?? 'Location' }}</span>
                        <span>| {{ $user->userStatus ?? 'Status' }}</span>
                    </div>
                </div>
            </div>
            
            <section class="about-section">
                <h3>About us</h3>
                <p>{{ $employer -> aboutus ?? '' }}</p>
            </section>

            <section class="contacts-section">
                <h3>Contacts</h3>
                <dl>
                    <dt>Phone Number:</dt>
                    <dd>+{{ $user->phonenumber ?? '' }}</dd>

                    <dt>E-mail:</dt>
                    <dd>{{ $user->email ?? '' }}</dd>
                                        
                </dl>
            </section>

            <section class="CEO-section">
                <h3>CEO</h3>
                <p>{{ $employer->ceo }}</p>
        
            </section>
        </div>

        <div class="Mid-column">
            <section class="CHRO-section">
                <h3>CHRO</h3>
                <p>{{ $employer-> chro ?? 'Do not have one'}}</p>
            </section>

            <section class="Team-section">
                <h3>Team</h3>
                <p>{{ $employer -> team }}</p>
            </section>

            <section class="HQ-section">
                <h3>Headquarters</h3>
                <p>{{ $employer->headquarters }}</p>

            </section>

            <section class="revenue-section">
                <h3>revenue</h3>
                <p>{{ $employer->revenue }}€</p>
            </section>
        </div>

        <div class = "right-column">
            <h3>Job Offers</h3>
            <ul>
                @foreach($job_offers as $job_offer)
                    <li class="job-offer-item">
                        <a href="{{ route('job-offers.show', $job_offer->idoffer) }}" class="card">
                            <p>{{$job_offer->title}}</p>
                            <div class="inner-card">
                                <p>Tag: {{ $job_offer -> tag }} </p>
                                <p>Salary: {{ $job_offer -> salary }}€</p>
                            </div>
                        </a>
                        <div class="job-offer-actions">
                            <a href="{{ route('job-offers.show', $job_offer->idoffer) }}" class="edit-btn">Edit</a>
                            <form action="{{ route('job-offers.destroy', $job_offer->idoffer) }}" method="POST" class="delete-form" onsubmit="return confirm('Are you sure you want to delete this job offer?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
            <div class = "button-Card">
                <a href="{{ route('job-offers.create') }}" class="create-job-offer-btn">Create New Job Offer</a>
            </div>
            

        </div>

    </div>
</div>
@endsection