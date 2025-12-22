@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/modal.css') }}">
<link rel="stylesheet" href="{{ asset('css/editProfileUser.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
                            src="{{ $user->avatar }}"
                            data-default-src="{{ asset('images/Profile_Icon.svg') }}"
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
                        @if ($user->usertype === 'Employer') Company Name @else Name @endif
                    </label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" placeholder="Enter name" required>
                </div>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" class="form-control" value="{{ old('username', $user->username) }}" placeholder="Enter username" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" placeholder="Enter email" required>
                </div>

                <div class="form-group">
                    <label for="phonenumber">Phone Number</label>
                    <input type="tel" name="phonenumber" id="phonenumber" class="form-control" value="{{ old('phonenumber', $user->phonenumber) }}" placeholder="Enter phone">
                </div>

                <x-location-input name="location" :value="$user->location" />
            </div>

            @if ($user->usertype === 'Job Seeker')
            <div class="form-section">
                <div class="form-group">
                    <label for="birthdate">Date of Birth</label>
                    @php
                    $dob = $jobSeeker->birthdate;
                    if($dob && $dob instanceof \Carbon\Carbon) {
                    $dob = $dob->format('Y-m-d');
                    }
                    @endphp
                    <input type="date" name="birthdate" id="birthdate" class="form-control"
                        value="{{ old('birthdate', $dob) }}">
                </div>

                <div class="form-group">
                    <label for="aboutme">About Me</label>
                    <textarea name="aboutme" id="aboutme" class="form-control" rows="5" placeholder="Tell us about yourself...">{{ old('aboutme', $jobSeeker->aboutme) }}</textarea>
                </div>

                <div class="form-group">
                    <label>Experience</label>
                    @php
                        $experiences = [];
                        if (!empty(old('experience'))) {
                            $experiences = old('experience');
                        } elseif (!empty($jobSeeker->experience)) {
                            $experiences = is_array($jobSeeker->experience) ? $jobSeeker->experience : (array)$jobSeeker->experience;
                        }
                    @endphp

                    <div id="experience-list">
                        @foreach($experiences as $exp)
                        <div class="repeat-item" style="display:flex; gap:6px; margin-bottom:6px; font-size:0.9rem;">
                            <input type="text" name="experience[]" class="form-control" value="{{ $exp }}" placeholder="" readonly style="background-color:#f5f5f5; font-size:0.9rem; padding:6px 10px; pointer-events:none;" tabindex="-1" />
                            <button type="button" class="btn btn-sm" style="background-color: #e74c3c; color: white; font-size:0.85rem; padding:6px 12px;" onclick="removeItem(this)"><i class="fas fa-trash"></i></button>
                        </div>
                        @endforeach
                    </div>

                    <div class="repeat-item" style="display:flex; gap:6px; margin-bottom:6px; font-size:0.9rem;">
                        <input type="text" id="experience-new" class="form-control" placeholder="e.g. Senior Developer at ACME (2018-2022)" style="font-size:0.9rem; padding:6px 10px;" />
                        <button type="button" class="btn btn-sm btn-primary" style="font-size:0.85rem; padding:6px 12px;" onclick="addNewExperience()"><i class="fas fa-plus"></i></button>
                    </div>
                </div>

                <div class="form-group">
                    <label>Education</label>
                    @php
                        $educations = [];
                        if (!empty(old('education'))) {
                            $educations = old('education');
                        } elseif (!empty($jobSeeker->education)) {
                            $educations = is_array($jobSeeker->education) ? $jobSeeker->education : (array)$jobSeeker->education;
                        }
                    @endphp

                    <div id="education-list">
                        @foreach($educations as $edu)
                        <div class="repeat-item" style="display:flex; gap:6px; margin-bottom:6px; font-size:0.9rem;">
                            <input type="text" name="education[]" class="form-control" value="{{ $edu }}" placeholder="" readonly style="background-color:#f5f5f5; font-size:0.9rem; padding:6px 10px; pointer-events:none;" tabindex="-1" />
                            <button type="button" class="btn btn-sm" style="background-color: #e74c3c; color: white; font-size:0.85rem; padding:6px 12px;" onclick="removeItem(this)"><i class="fas fa-trash"></i></button>
                        </div>
                        @endforeach
                    </div>

                    <div class="repeat-item" style="display:flex; gap:6px; margin-bottom:6px; font-size:0.9rem;">
                        <input type="text" id="education-new" class="form-control" placeholder="e.g. MSc Computer Engineering, University X" style="font-size:0.9rem; padding:6px 10px;" />
                        <button type="button" class="btn btn-sm btn-primary" style="font-size:0.85rem; padding:6px 12px;" onclick="addNewEducation()"><i class="fas fa-plus"></i></button>
                    </div>
                </div>

                <div class="form-group">
                    <label>Certifications</label>
                    @php
                        $certs = [];
                        if (!empty(old('certifications'))) {
                            $certs = old('certifications');
                        } elseif (!empty($jobSeeker->certifications)) {
                            $certs = is_array($jobSeeker->certifications) ? $jobSeeker->certifications : (array)$jobSeeker->certifications;
                        }
                    @endphp

                    <div id="certifications-list">
                        @foreach($certs as $c)
                        <div class="repeat-item" style="display:flex; gap:6px; margin-bottom:6px; font-size:0.9rem;">
                            <input type="text" name="certifications[]" class="form-control" value="{{ $c }}" placeholder="" readonly style="background-color:#f5f5f5; font-size:0.9rem; padding:6px 10px; pointer-events:none;" tabindex="-1" />
                            <button type="button" class="btn btn-sm" style="background-color: #e74c3c; color: white; font-size:0.85rem; padding:6px 12px;" onclick="removeItem(this)"><i class="fas fa-trash"></i></button>
                        </div>
                        @endforeach
                    </div>

                    <div class="repeat-item" style="display:flex; gap:6px; margin-bottom:6px; font-size:0.9rem;">
                        <input type="text" id="certifications-new" class="form-control" placeholder="e.g. AWS Certified Solutions Architect" style="font-size:0.9rem; padding:6px 10px;" />
                        <button type="button" class="btn btn-sm btn-primary" style="font-size:0.85rem; padding:6px 12px;" onclick="addNewCertification()"><i class="fas fa-plus"></i></button>
                    </div>
                </div>

                <x-lang-input name="languages" :selected="$jobSeeker->languages ?? []" :options="$allLanguages" />

                <div class="form-group">
                    <label for="resume">Resume (PDF, Doc, Image)</label>

                    @if($jobSeeker->resume)
                    <div class="current-resume-display" style="margin-bottom: 10px; padding: 10px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; display: flex; align-items: center; justify-content: space-between;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#15803d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                            </svg>
                            <span style="color: #15803d; font-weight: 500; font-size: 0.9rem;">Current CV Uploaded</span>
                        </div>
                        <a href="{{ asset('storage/' . $jobSeeker->resume) }}" target="_blank" class="btn btn-sm btn-outline-success" style="font-size: 0.8rem; text-decoration: none; border: 1px solid #15803d; color: #15803d; padding: 4px 10px; border-radius: 4px;">
                            View File
                        </a>
                    </div>
                    @endif

                    <input type="file" name="resume" id="resume" class="form-control" hidden accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">

                    <div id="resume-upload-area" class="resume-upload-box" onclick="document.getElementById('resume').click()" style="border: 2px dashed #cbd5e1; padding: 30px; border-radius: 12px; cursor: pointer; text-align: center; transition: all 0.3s ease;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 10px;">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="17 8 12 3 7 8"></polyline>
                            <line x1="12" y1="3" x2="12" y2="15"></line>
                        </svg>
                        <br>
                        <span id="resume-filename" style="color: #64748b; font-weight: 500;">
                            Click to Upload New Resume (PDF, DOC, JPG)
                        </span>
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
                            <label for="ceo">CEO</label>
                            <input type="text" name="ceo" id="ceo" class="form-control" value="{{ old('ceo', $employer->ceo) }}" placeholder="Tell us who is the CEO">
                        </div>
                        <div class="form-group">
                            <label for="chro">CHRO</label>
                            <input type="text" name="chro" id="chro" class="form-control" value="{{ old('chro', $employer->chro) }}" placeholder="Tell us who is the CHRO">
                        </div>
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

        <div class="profile-content-card danger-zone" style="margin-top: 3rem; border: 1px solid #fee2e2; background-color: #fffafb; display: flex; flex-direction: column; align-items: center; text-align: center; padding: 2rem;">
            <h3 style="color: #991b1b; margin-top: 0;">Danger Zone</h3>
            <p style="color: #6b7280; font-size: 0.9rem; max-width: 400px; margin-bottom: 1.5rem;">
                Once you delete your account, all of your data will be permanently removed.
            </p>
            <button type="button" onclick="openDeleteModal()" style="background-color: #e74c3c; color: white; padding: 0.8rem 2rem; border: none; border-radius: 8px; cursor: pointer">
                Delete Account
            </button>
        </div>

        <div id="delete-account-modal" style="display: none;">
            <div class="delete-modal-content" style="text-align: center;">
                <h3 style="text-align: center; width: 100%;">Delete Account</h3>
                <p style="text-align: center; font-size: 1.1rem; margin-bottom: 20px;">
                    Are you absolutely sure? This action is permanent and cannot be undone.
                </p>

                <form id="delete-account-form" action="{{ route('deleteAccount') }}" method="POST" style="width: 100%;">
                    @csrf
                    @method('DELETE')

                    <div class="modal-actions" style="display: flex; justify-content: center; gap: 15px; margin-top: 10px;">
                        <button type="button" class="btn btn-primary" onclick="closeDeleteModal()" style="min-width: 140px; padding: 10px 20px;">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-cancel" style="min-width: 140px; padding: 10px 20px;">
                            Delete
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/editProfile.js') }}"></script>
@endpush