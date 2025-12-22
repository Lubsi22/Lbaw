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
            <a href="{{ route('job-offers.apply.form', ['id' => $jobId]) }}" class="btn btn-apply">Apply Now</a>
            <button class="heart-btn {{ $isFav ? 'fav' : '' }}" data-id="{{ $jobId }}" onclick="toggleFavorite(this)" aria-label="Add to favorites">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </button> 
        </div>
        @elseif ($isOwner)
        <div class="job-offer-actions">
            @if($job_offer->isactive)
            <a href="{{ route('job-offers.edit', $job_offer->idoffer) }}" class=" btn btn-edit">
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
                    <button type="submit" class="btn btn-close"><span>Close</span></button>
                </form>
            @endif
            <form id="delete-job-offer-form-{{ $job_offer->idoffer }}"
                action="{{ route('job-offers.destroy', $job_offer->idoffer) }}" method="POST"
                style="display:inline;">
                @csrf
                @method('DELETE')

                <button type="button" class="btn btn-delete"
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
                    <a href="{{ url('/profile/' . $job_offer->employer->user->id) }}" class=" btn btn-view-profile">
                        View Employer Profile
                    </a>
                </div>
            </div>
        </aside>

    </div>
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