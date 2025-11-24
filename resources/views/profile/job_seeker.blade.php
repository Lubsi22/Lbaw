@extends('layouts.app')

@push('styles')

<link rel="stylesheet" href="{{ asset('css/profileJS.css') }}">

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
                        <span>{{ $age ?? 'Age' }}</span>
                        <span>| {{ $user->location ?? 'Location' }}</span>
                        <span>| {{ $user->userStatus ?? 'Status' }}</span>
                    </div>
                </div>
            </div>
            
            <section class="about-section">
                <h3>About Me</h3>
                <p>{{ $jobSeeker -> aboutme ?? '' }}</p>
            </section>

            <section class="contacts-section">
                <h3>Contacts</h3>
                <dl>
                    <dt>Phone Number:</dt>
                    <dd>+{{ $user->phonenumber ?? '' }}</dd>

                    <dt>E-mail:</dt>
                    <dd>{{ $user->email ?? '' }}</dd>

                    <dt>Links:</dt>
                    <dd>
                        <ul>
                            @foreach($links as $link)
                                <li><a href="{{ $link }}" target="_blank" rel="noopener">{{ $link }}</a></li>
                            @endforeach
                        </ul>
                    </dd>
                                        
                </dl>
            </section>

            <section class="resume-section">
                <h3>Resume</h3>
                    @if ($resume)
                    <ul>
                         <li>
                            <a href="{{ Storage::url($resume) }}"target="_blank"><img src="images/Frame.png" alt="">  Curriculum</a>
                        </li>
                    </ul>
                    @else
                        <p>No resume uploaded.</p>
                    @endif
            </section>
        </div>

        <div class="right-column">
            <section class="experience-section">
                <h3>Experience</h3>
                <div class="experience-item">
                    <ul>
                        @foreach ($experiences as $experience)
                            <li>{{ $experience }}</li>
                        @endforeach
                    </ul>
                </div>
            </section>

            <section class="education-section">
                <h3>Education</h3>
                <div class="education-item">
                    <ul>
                        @foreach ($educations as $education)
                            <li>{{ $education }}</li>
                        @endforeach
                    </ul>
                </div>
            </section>

            <section class="certification-section">
                <h3>Certifications</h3>
                <div class="certification-item">
                    <ul>
                        @foreach ($certifications as $certification)
                            <li>{{ $certification }}</li>
                        @endforeach
                </div>

            </section>

            <section class="language-section">
                <h3>Languages</h3>
                <ul>
                    @foreach ($languages as $language)
                        <li>{{ $language }}</li>
                    @endforeach
                </ul>
            </section>
        </div>
    </div>
</div>
@endsection