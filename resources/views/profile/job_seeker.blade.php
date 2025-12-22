@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/Profile.css') }}">
@endpush

@section('content')
<div class="profile-page-wrapper">

    <div class="profile-page-header">
        <div class="profile-page-header-content">
            <h1>My Profile</h1>
            @if (auth()->id() === $user->id)
            <a href="{{ route('profile.edit') }}" class="profile-edit-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
                Edit Profile
            </a>
            @endif
        </div>
    </div>

    <div class="profile-top-grid">

        <div class="profile-content-card profile-avatar-card">
            <div class="profile-avatar-wrapper">
                <img src="{{ $user->avatar }}"
                    alt="{{ $user->name }}"
                    class="profile-avatar-img">
            </div>

            <h2 class="profile-user-name">{{ $user->name }}</h2>
            <p class="profile-user-handle">{{ '@' . $user->username }}</p>

            <div class="profile-badges">
                @if($age) <span class="profile-badge">{{ $age }} Years Old</span> @endif
                <span class="profile-badge">{{ $user->location ?? 'Location' }}</span>
                <!--<span class="profile-badge">{{ $user->userStatus }}</span> -->
            </div>
        </div>

        <div class="profile-content-card profile-about-card">
            <h3>About Me</h3>
            <p class="profile-about-text">
                {{ $jobSeeker->aboutme ?? 'No bio added yet.' }}
            </p>
        </div>

        <div class="profile-content-card">
            <h3>Contacts</h3>
            <div class="profile-contact-list">
                <div class="profile-contact-item">
                    <span class="label">Phone</span>
                    <span class="value">{{ $user->phonenumber ?? 'N/A' }}</span>
                </div>
                <div class="profile-contact-item">
                    <span class="label">Email</span>
                    <span class="value">{{ $user->email }}</span>
                </div>
                <div class="profile-contact-item">
                    <span class="label">Links</span>
                    <div class="value profile-links-list">
                        @forelse($links as $link)
                        <a href="{{ $link }}" target="_blank" rel="noopener" class="profile-external-link">
                            {{ parse_url($link, PHP_URL_HOST) ?? 'Link' }} ↗
                        </a>
                        @empty
                        <span class="text-muted">No links.</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="profile-bottom-container">

        <section class="profile-content-card">
            <h3>Experience</h3>
            @if(count($experiences) > 0)
            <ul class="profile-timeline-list">
                @foreach ($experiences as $experience)
                <li>
                    <div class="profile-bullet"></div>
                    @php
                        $expText = $experience;
                        // Wrap year ranges like 2018-2022 with parentheses if not already
                        $expText = preg_replace('/(?<!\()\b(\d{4}\s*-\s*\d{4})\b(?!\))/','($1)',$expText);
                    @endphp
                    <div class="profile-timeline-content">{{ $expText }}</div>
                </li>
                @endforeach
            </ul>
            @else
            <p class="text-muted">No experience listed.</p>
            @endif
        </section>

        <section class="profile-content-card">
            <h3>Education</h3>
            @if(count($educations) > 0)
            <ul class="profile-timeline-list">
                @foreach ($educations as $education)
                <li>
                    <div class="profile-bullet education"></div>
                    @php
                        $eduText = $education;
                        $eduText = preg_replace('/(?<!\()\b(\d{4}\s*-\s*\d{4})\b(?!\))/','($1)',$eduText);
                    @endphp
                    <div class="profile-timeline-content">{{ $eduText }}</div>
                </li>
                @endforeach
            </ul>
            @else
            <p class="text-muted">No education listed.</p>
            @endif
        </section>

        <div class="profile-grid-2-col">
            <section class="profile-content-card">
                <h3>Certifications</h3>
                @if(count($certifications) > 0)
                <ul class="profile-bullet-list">
                    @foreach ($certifications as $certification)
                    @php
                        $certText = $certification;
                        $certText = preg_replace('/(?<!\()\b(\d{4}\s*-\s*\d{4})\b(?!\))/','($1)',$certText);
                    @endphp
                    <li>{{ $certText }}</li>
                    @endforeach
                </ul>
                @else
                <p class="text-muted">None listed.</p>
                @endif
            </section>

            <section class="profile-content-card">
                <h3>Languages</h3>
                @if(count($languages) > 0)
                <div class="profile-tags-container">
                    @foreach ($languages as $language)
                    <span class="profile-tag">{{ $language }}</span>
                    @endforeach
                </div>
                @else
                <p class="text-muted">None listed.</p>
                @endif
            </section>
        </div>

        <section class="profile-content-card">
            <h3>Resume</h3>
            @if ($resume)
            <a href="{{ Storage::url($resume) }}" target="_blank" class="profile-resume-btn">
                <div class="icon-box">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                    </svg>
                </div>
                <div class="text-box">
                    <span class="filename">Download CV</span>
                    <span class="filetype">PDF / DOCX</span>
                </div>
            </a>
            @else
            <p class="text-muted">No resume uploaded.</p>
            @endif
        </section>

    </div>
</div>
@endsection