@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/editProfileJS.css') }}">
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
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
                <input type="file" name="profile_picture" id="profile_picture" accept="image/*" hidden>

                <div class="image-upload-container" style="display: flex; flex-direction: column; align-items: center;">
                    
                    <div id="trigger-upload" style="position: relative; cursor: pointer;">
                        
                        <img id="preview_image"
                            src="{{ $user->profilepicturepath ? Storage::url($user->profilepicturepath) : asset('images/Profile_Icon.png') }}"
                            data-default-src="{{ asset('images/Profile_Icon.png') }}"
                            alt="Profile Preview"
                            class="profile-preview-img"
                            style="object-fit: cover; width: 150px; height: 150px; border-radius: 50%;">

                        <div class="upload-overlay">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="17 8 12 3 7 8"></polyline>
                                <line x1="12" y1="3" x2="12" y2="15"></line>
                            </svg>
                            <span>Change Photo</span>
                        </div>
                    </div>

                    <button type="button" 
                            id="btn-remove-photo"
                            class="btn btn-secondary mt-3"
                            style="{{ $user->profilepicturepath ? '' : 'display: none;' }}">
                        Remove Photo
                    </button>
                </div>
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
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" placeholder="@if ($user->usertype === 'Employer') Enter company name @else Enter your name @endif" required>
                </div>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" class="form-control" value="{{ old('username', $user->username) }}" placeholder="Enter your username" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" placeholder="Enter your email address" required>
                </div>

                <div class="form-group">
                    <label for="phonenumber">Phone Number</label>
                    <input type="tel" name="phonenumber" id="phonenumber" class="form-control" value="{{ old('phonenumber', $user->phonenumber) }}" placeholder="Enter your phone number">
                </div>

                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" name="location" id="location" class="form-control" value="{{ old('location', $user->location) }}" placeholder="Enter your location">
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
                    <label for="languages" class="label-title">Languages You Speak</label>
                    <select id="languages-select" name="languages[]" multiple placeholder="Select your languages..." class="form-control">
                        @foreach($allLanguages as $lang)
                        @php
                            $savedLangs = $jobSeeker->languages;
                            if (is_string($savedLangs)) {
                                $savedLangs = explode(',', trim($savedLangs, '{}'));
                            }
                            $selectedValues = old('languages', $savedLangs ?? []);
                        @endphp
                            <option value="{{ $lang['name'] }}" 
                                {{ in_array($lang['name'], old('languages', $jobSeeker->languages ?? [])) ? 'selected' : '' }}>
                                {{ $lang['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="resume">Update Resume (PDF/Doc)</label>
                    <input type="file" name="resume" id="resume" class="form-control" hidden>
                    <div onclick="document.getElementById('resume').click()" style="position: relative; cursor: pointer;">
                        <div class="upload-overlay" style="border: 1px solid #ccc; padding: 10px; border-radius: 5px; text-align: center;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="17 8 12 3 7 8"></polyline>
                                <line x1="12" y1="3" x2="12" y2="15"></line>
                            </svg>
                            <span style="font-size:15px; margin-left: 5px;">Update Resume</span>
                        </div>
                    </div>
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
                        <input type="number" name="revenue" id="revenue" class="form-control" step="0.01" value="{{ old('revenue', $employer->revenue) }}" placeholder="Enter annual revenue">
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    console.log('Script Profile Edit Loaded!'); 

    const previewImage = document.getElementById('preview_image');
    const removeBtn = document.getElementById('btn-remove-photo');
    const removeInput = document.getElementById('remove_profile_picture');
    const fileInput = document.getElementById('profile_picture');
    const triggerUpload = document.getElementById('trigger-upload');

    if (!previewImage || !removeBtn || !removeInput || !fileInput) {
        console.error('Not Found.');
        return;
    }
-
    removeBtn.addEventListener('click', function(e) {
        e.preventDefault(); 
        console.log('Remove Button Clicked');

        const defaultSrc = previewImage.getAttribute('data-default-src');
        
        if (defaultSrc) {
            previewImage.src = defaultSrc;
        }

        fileInput.value = ''; 
        removeInput.value = '1'; 
        removeBtn.style.display = 'none'; 
    });

    if (triggerUpload) {
        triggerUpload.addEventListener('click', function() {
            fileInput.click();
        });
    }

    fileInput.addEventListener('change', function(event) {
        console.log('Arquivo selecionado');
        if (event.target.files && event.target.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                previewImage.src = e.target.result;
                removeBtn.style.display = 'inline-block'; 
                removeInput.value = '0'; 
            };

            reader.readAsDataURL(event.target.files[0]);
        }
    });

    const langSelect = document.getElementById('languages-select');
    if (langSelect) {
        new TomSelect(langSelect, {
            plugins: ['remove_button'],
            persist: false,
            create: false,
            maxItems: 15,
            hideSelected: true, 
            closeAfterSelect: false, 
            placeholder: "Search and select languages...",
            onItemAdd: function() {
                this.setTextboxValue('');
                this.refreshOptions();
            }
        });
    }
});
</script>
@endsection