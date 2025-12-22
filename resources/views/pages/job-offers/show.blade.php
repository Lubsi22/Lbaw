@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/JobOffer.css') }}">
<link rel="stylesheet" href="{{ asset('css/ApplicationsTableJS.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endpush

@section('content')
<div class="job-page-wrapper">
    @php
        $jobId = $job_offer->idoffer ?? $job_offer->id ?? null;
        $user = Auth::user();
        $isOwner = $user && $job_offer->employer && ($user->id === $job_offer->employer->user->id);
        $isJobSeeker = $user && $user->jobSeeker; 
        $application = $isJobSeeker 
        ? $user->jobSeeker->applications()->where('idoffer', $jobId)->first() 
        : null;
        $isFav = $isJobSeeker && $user->favorites && $user->favorites->contains($jobId);
        @endphp
    <div class="back-nav">
        <a href="{{ url()->previous() }}" style="color: var(--text-light); text-decoration: none;">
            <i class="fas fa-arrow-left"></i> Back to Jobs
        </a>

    </div>
    <div class="job-page-header-content">
        <h1 class="job-title">{{ $job_offer->title }}</h1>
        @if($isJobSeeker)
        <div class="header-actions">
            @if($application && $application->status === 'Sent')
                {{-- VIEW BUTTON --}}
                <button type="button"
                    class="js-app-btn js-app-btn-secondary"
                    data-description="{{ $application->briefdescription }}"
                    data-cv-path="{{ asset('storage/' . $application->cvimagepath) }}"
                    onclick="openViewModal(this)">
                    View Application
                </button>

                {{-- EDIT BUTTON --}}
                <button type="button"
                    class="js-app-btn js-app-btn-primary"
                    data-description="{{ $application->briefdescription }}"
                    data-update-url="{{ route('jobseeker.applications.update', $application->idapplication) }}"
                    onclick="openEditModal(this)">
                    Edit Application
                </button>

                {{-- WITHDRAW BUTTON --}}
                <form id="withdraw-form-{{ $application->idapplication }}"
                    action="{{ route('applications.destroy', $application->idapplication) }}"
                    method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                        class="js-app-btn js-app-btn-danger"
                        onclick="openWithdrawModal('{{$application->idapplication }}')">
                        Withdraw Application
                    </button>
                </form>

            @elseif($application && $application->status === 'Accepted')
                <a href="{{ route('jobseeker.applications.interview', $application->idapplication) }}" class="js-app-btn js-app-btn-primary" >View Interview</a>
            
            @elseif(!$application)
                @php
                    $canApply = $job_offer->startdate <= now() && 
                                $job_offer->enddate >= now() && 
                                $job_offer->isactive && 
                                $job_offer->jobofferstatus === 'Approved';
                    
                    // Debug: uncomment to see why applications are closed
                    // dd([
                    //     'startdate' => $job_offer->startdate,
                    //     'enddate' => $job_offer->enddate,
                    //     'now' => now(),
                    //     'isactive' => $job_offer->isactive,
                    //     'jobofferstatus' => $job_offer->jobofferstatus,
                    //     'startdate_check' => $job_offer->startdate <= now(),
                    //     'enddate_check' => $job_offer->enddate >= now(),
                    // ]);
                @endphp
                @if($canApply)
                    <a href="{{ route('job-offers.apply.form', ['id' => $jobId]) }}" class="js-app-btn js-app-btn-primary">Apply Now</a>
                @else
                    <span class="js-app-btn js-app-btn-secondary" style="opacity: 0.6; cursor: not-allowed;">Applications Closed</span>
                @endif
            @endif
            <button class="heart-btn {{ $isFav ? 'fav' : '' }}" data-id="{{ $jobId }}" onclick="toggleFavorite(this)" aria-label="Add to favorites">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </button> 
        </div>
        @elseif ($isOwner)
        <div class="job-offer-actions">
            @if($job_offer->isactive)
            <a href="{{ route('job-offers.edit', $job_offer->idoffer) }}" class="js-app-btn js-app-btn-primary"">
                <span style="display: flex; justify-content: center; align-items: center; gap: 3px;">
                     Edit
                </span>
            </a>
            @endif
            @if($job_offer->isactive)
                <form action="{{ route('job-offers.close', $job_offer->idoffer) }}" method="POST"
                    style="display:inline;"
                    onsubmit="return confirm('Are you sure you want to close this job offer?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="js-app-btn js-app-btn-close"><span>Close</span></button>
                </form>
            @endif
            <form id="delete-job-offer-form-{{ $job_offer->idoffer }}"
                action="{{ route('job-offers.destroy', $job_offer->idoffer) }}" method="POST"
                style="display:inline;">
                @csrf
                @method('DELETE')

                <button type="button" class="js-app-btn js-app-btn-delete"
                    onclick="openDeleteJobOfferModal('{{ $jobId }}')">
                    <span>Delete</span>
                </button>
            </form>
        </div>
        @endif
    </div>
    
    <div class="detail-grid">
        <div class="job-main-content">
            <section class="detail-card">
                <h3>Description</h3>
                <p class="description-text">{{ $job_offer->description }}</p>
            </section>

            <section class="detail-card">
                <h3>Your Role</h3>
                <p class="description-text">{{ $job_offer->details }}</p>
            </section>

            <section class="detail-card">
                <h3>Requirements</h3>
                <ul class="job-bullet-list">
                    @forelse($job_offer->listofrequirements ?? [] as $requirement)
                    <li>{{ $requirement }}</li>
                    @empty
                    <li class="text-muted">No specific requirements listed.</li>
                    @endforelse
                </ul>
            </section>

            <div class="data-row-cards">
                <section class="detail-card mini">
                    <h3>Salary</h3>
                    <p class="description-text">{{ number_format($job_offer->salary, 0) }}€ / year</p>
                </section>
                <section class="detail-card mini">
                    <h3>Schedule</h3>
                    <div class="tag-labels">
                        <p class="tag-label">{{ $job_offer->schedule }}</p>
                    </div>
                </section>
            </div>
        </div>

        <aside class="job-sidebar">
            @php
                $endDate = \Carbon\Carbon::parse($job_offer->enddate);
                $now = \Carbon\Carbon::now()->startOfDay(); 
                $daysLeft = $now->greaterThan($endDate) ? 0 : $now->diffInDays($endDate);
                $daysLeft = $daysLeft < 0 ? 0 : ceil($daysLeft); 
            @endphp
            <div class="detail-card countdown-card {{ $daysLeft <= 3 && $daysLeft > 0 ? 'urgent' : '' }} {{ $daysLeft == 0 ? 'expired' : '' }}">
                <h3>Application Status</h3>
                
                <div class="countdown-value">
                    @if($daysLeft > 0)
                        <i class="fas fa-hourglass"></i>
                        <span>Closing in <strong>{{ $daysLeft }} days</strong></span>
                    @else
                        <i class="fas fa-calendar-time" style="color: #dc3545;"></i>
                        <span style="color: #dc3545;">Applications <strong>Closed</strong> (0 days left)</span>
                    @endif
                </div>

                <p class="date-range-text">
                    <i class="fas fa-calendar-check"></i>
                    Deadline: {{ $endDate->format('d M Y') }}
                </p>
            </div>
            <div class="detail-card">
                <h3>Employer Involved</h3>

                <div class="side-field-group">
                    <label>Company</label>
                    <div class="descriptive-text">{{ $job_offer->employer->user->name }}</div>
                </div>

                <div class="side-field-group">
                    <label>Sector</label>
                    <div class="tag-labels">
                        <span class="tag-label">{{ $job_offer->tag }}</span>
                    </div>
                </div>

                <div class="side-field-group">
                    <label>Contact Email</label>
                    <div class="descriptive-text">{{ $job_offer->employer->user->email }}</div>
                </div>

                <div class="side-field-group">
                    <label>Location</label>
                    <div class="descriptive-text">Viseu, Portugal</div>
                </div>

                <div style="margin-top: 1.9rem; display: flex; align-items: center; justify-content: center;">
                    <a href="{{ url('/profile/' . $job_offer->employer->user->id) }}" class="js-app-btn js-app-btn-secondary" style="width: 100%;">
                        View Employer Profile
                    </a>
                </div>
            </div>
        </aside>

    </div>

    {{-- WITHDRAW MODAL --}}
    <dialog id="js-withdraw-modal" class="js-modal">
        <div class="js-modal-content">
            <h3 class="js-modal-title">Withdraw Application?</h3>
            <p class="js-modal-text">Are you sure you want to withdraw this application? This action cannot be undone.</p>
            <div class="js-modal-actions">
                <button type="button" class="js-app-btn js-app-btn-secondary" onclick="this.closest('dialog').close()">
                    Cancel
                </button>
                <button type="button" class="js-app-btn js-app-btn-danger" onclick="confirmWithdraw()">
                    Yes, Withdraw
                </button>
            </div>
        </div>
    </dialog>

    {{-- EDIT MODAL --}}
    <dialog id="js-edit-modal" class="js-modal">
        <div class="js-modal-content">
            <h3 class="js-modal-title">Edit Application</h3>

            @if ($errors->any())
            <div style="background-color: #ffeaea; color: #d94156; padding: 10px; border-radius: 6px; margin-bottom: 15px; border: 1px solid #f5c6cb;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    document.getElementById('js-edit-modal').showModal();
                });
            </script>
            @endif

            <form id="js-edit-form" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div style="margin-bottom: 20px;">
                    <label style="display:block; font-weight:600; color:#444;">Brief Description</label>
                    <textarea id="js-edit-description" name="brief_description" class="js-form-control" rows="4" required></textarea>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display:block; font-weight:600; color:#444;">Update CV</label>
                    <input type="file" name="cv" accept=".pdf,.jpg,.jpeg,.png" class="js-form-control" style="padding: 6px;">
                    <small style="color: #666; display: block; margin-top: 5px;">Leave empty to keep current CV.</small>
                </div>

                <div class="js-modal-actions">
                    <button type="button" class="js-app-btn js-app-btn-secondary" onclick="this.closest('dialog').close()">Cancel</button>
                    <button type="submit" class="js-app-btn js-app-btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- VIEW MODAL --}}
    <dialog id="js-view-modal" class="js-modal js-modal-lg">
        <div class="js-modal-content">
            <h3 class="js-modal-title">Application Details</h3>

            <div class="js-modal-body">
                <label style="display:block; font-weight:600; color:#444;">Your Brief Description:</label>
                <div id="js-view-description" class="js-modal-description-text"></div>

                <label style="display:block; font-weight:600; color:#444; margin-top: 25px;">Submitted CV:</label>
                <div class="js-cv-image-container">
                    <p id="js-view-cv-error" class="js-hidden" style="color: #dc3545; font-weight: 600; padding: 10px 0;">
                        Your CV can't be loaded.
                    </p>

                    <img id="js-view-cv-img" src="" alt="Application CV" class="js-modal-cv-img js-hidden">
                    <iframe id="js-view-cv-iframe" src="" class="js-modal-cv-iframe js-hidden"></iframe>

                    <div id="js-view-cv-actions" class="js-hidden" style="margin-top: 10px; text-align: right;">
                        <a id="js-view-cv-link" href="#" target="_blank" class="js-app-btn js-app-btn-secondary">
                            Open File in New Tab
                        </a>
                    </div>
                </div>
            </div>

            <div class="js-modal-actions">
                <button type="button" class="js-app-btn js-app-btn-secondary" onclick="this.closest('dialog').close()">
                    Close
                </button>
            </div>
        </div>
    </dialog>
</div>

<dialog id="js-delete-job-offer-modal" class="js-modal">
    <div class="js-modal-content">
        <h3 class="js-modal-title">Delete Job Offer?</h3>

        <p class="js-modal-text">
            Are you sure you want to delete this job offer?
            <br>
            <strong>This action cannot be undone.</strong>
        </p>

        <div class="js-modal-actions">
            <button type="button"
                class="js-app-btn js-app-btn-secondary"
                onclick="this.closest('dialog').close()">
                Cancel
            </button>

            <button type="button"
                class="js-app-btn js-app-btn-danger"
                onclick="confirmDeleteJobOffer()">
                Yes, Delete
            </button>
        </div>
    </div>
</dialog>

<script>
    let deleteJobOfferFormId = null;
    const deleteJobOfferModal = document.getElementById('js-delete-job-offer-modal');

    function openDeleteJobOfferModal(jobOfferId) {
        deleteJobOfferFormId = 'delete-job-offer-form-' + jobOfferId;
        deleteJobOfferModal.showModal();
    }

    function confirmDeleteJobOffer() {
        if (deleteJobOfferFormId) {
            document.getElementById(deleteJobOfferFormId).submit();
        }
    }

    deleteJobOfferModal.addEventListener('close', () => {
        deleteJobOfferFormId = null;
    });

    document.querySelectorAll('.js-modal').forEach(modal => {
        modal.addEventListener('click', event => {
            if (event.target === modal) {
                modal.close();
            }
        });
    });
</script>

@endsection

@push('scripts')
    <script src="{{ asset('js/favorites.js') }}"></script>
    <script src="{{ asset('js/applicationActions.js') }}"></script>
@endpush