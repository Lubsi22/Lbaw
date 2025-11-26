@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/editProfileJS.css') }}">
@endpush

@section('content')
<div class="edit-profile-wrapper">
    <div class="edit-profile-card">
        <div class="edit-profile-header">
            <h1>Edit Profile</h1>
            <p class="text-muted">Update your personal information and public profile.</p>
        </div>

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="form-section centered-section">
                <div class="form-group">
                    <label class="label-title">Profile Picture</label>
                </div>

                <input type="hidden" name="remove_profile_picture" id="remove_profile_picture" value="0">

                <div class="image-upload-container" style="display: flex; flex-direction: column; align-items: center;">
                        
                    @php
                        $defaultAvatar = asset('images/Profile_Icon.png');;
                        $currentAvatar = $user->profilepicturepath ? Storage::url($user->profilepicturepath) : $defaultAvatar;
                    @endphp

                    <div onclick="document.getElementById('profile_picture').click()" style="display: flex; flex-direction: column; align-items: center; position: relative; cursor: pointer;">
                        <img id="preview_image"
                            src="{{ $currentAvatar }}"
                            data-default-src="{{ $defaultAvatar }}"
                            alt="Profile Preview"
                            class="profile-preview-img"
                            style="object-fit: cover; width: 150px; height: 150px; border-radius: 50%;">

                        <div class="upload-overlay">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="17 8 12 3 7 8"></polyline>
                                <line x1="12" y1="3" x2="12" y2="15"></line>
                            </svg>
                            <span>Change Photo</span>
                        </div>
                    </div>

                    <button type="button" 
                            id="btn-remove-photo"
                            class="btn btn-secondary"
                            style="margin-top: 10px; {{ !$user->profilepicturepath ? 'display: none;' : '' }}"
                            onclick="removeProfileImage()">
                        Remove Photo
                    </button>
                </div>

                <input type="file" name="profile_picture" id="profile_picture" class="hidden-input" accept="image/*" hidden onchange="previewImage(event)">

            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" class="form-control" value="{{ old('username', $user->username) }}" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="form-group">
                    <label for="phonenumber">Phone Number</label>
                    <input type="tel" name="phonenumber" id="phonenumber" class="form-control" value="{{ old('phonenumber', $user->phonenumber) }}">
                </div>

                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" name="location" id="location" class="form-control" value="{{ old('location', $user->location) }}">
                </div>
            </div>

            @if ($user->usertype === 'Job Seeker')
            <div class="form-section">
                <div class="form-group">
                    <label for="birthdate">Date of Birth</label>
                    <input type="date" name="birthdate" id="birthdate" class="form-control"
                        value="{{ old('birthdate', optional($jobSeeker->birthdate)->format('Y-m-d')) }}">
                </div>

                <div class="form-group">
                    <label for="aboutme">About Me</label>
                    <textarea name="aboutme" id="aboutme" class="form-control" rows="5" placeholder="Tell us about yourself...">{{ old('aboutme', $jobSeeker->aboutme) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="resume">Update Resume (PDF/Doc)</label>
                    <input type="file" name="resume" id="resume" class="form-control" hidden>
                    <div onclick="document.getElementById('resume').click()" style="position: relative; cursor: pointer;">
                        <div class="upload-overlay">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="17 8 12 3 7 8"></polyline>
                                <line x1="12" y1="3" x2="12" y2="15"></line>
                            </svg>
                            <span style="font-size: 15px;">Update Resume</span>
                        </div>
                    </div>
                </div>
            </div>

            @elseif ($user->usertype === 'Employer')
            <div class="form-section">
                <h3 class="section-title">Company Details</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="company_name">Company Name</label>
                        <input type="text" name="company_name" id="company_name" class="form-control" value="{{ old('company_name', $employer->tag) }}">
                    </div>

                    <div class="form-group">
                        <label for="revenue">Revenue</label>
                        <input type="number" name="revenue" id="revenue" class="form-control" step="0.01" value="{{ old('revenue', $employer->revenue) }}">
                    </div>
                </div>
            </div>
            @endif

            <div class="form-actions">
                <a href="{{ route('profile.show') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
    <script src="{{ asset('js/profile-edit.js') }}"></script>
@endpush
@endsection