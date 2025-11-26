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

                <div class="image-upload-container" onclick="document.getElementById('profile_picture').click()">
                    <img id="preview_image"
                        src="{{ $user->profilepicturepath ? Storage::url($user->profilepicturepath) : asset('images/default-profile.png') }}"
                        alt="Profile Preview"
                        class="profile-preview-img"
                        onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=e0e7ff&color=3b82f6'">

                    <div class="upload-overlay">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="17 8 12 3 7 8"></polyline>
                            <line x1="12" y1="3" x2="12" y2="15"></line>
                        </svg>
                        <span>Change Photo</span>
                    </div>
                </div>

                <input type="file" name="profile_picture" id="profile_picture" class="hidden-input" accept="image/*" onchange="previewImage(event)">
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="name">
                        @if ($user->usertype === 'Employer')
                        Company Name
                        @else
                        Name
                        @endif
                    </label>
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
            </div>

            @elseif ($user->usertype === 'Employer')
            <div class="form-section">
                <div class="form-group">
                    <label for="aboutus">About Us</label>
                    <textarea name="aboutus" id="aboutus" class="form-control" rows="5" placeholder="Tell us about your company...">{{ old('aboutus', $employer->aboutus) }}</textarea>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="revenue">Revenue</label>
                        <input type="number" name="revenue" id="revenue" class="form-control" step="0.01" value="{{ old('revenue', $employer->revenue) }}">
                    </div>
                </div>
            </div>
            @endif

            <!-- Action Buttons -->
            <div class="form-actions">
                <a href="{{ route('profile.show') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const output = document.getElementById('preview_image');
            output.src = reader.result;
        };
        // Check if a file was actually selected
        if (event.target.files.length > 0) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
@endsection