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
        $isFav = $isJobSeeker && $user->favorites && $user->favorites->contains($jobId);
        @endphp
    <div class="back-nav">
        <a href="{{ url()->previous() }}">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
    <div class="job-page-header-content">
        <div class="name-badge" style="display: flex; flex-direction: row; gap:10px; align-items: center;">
        <h1 class="job-title">{{ $job_offer->title }}</h1>
            @if($isOwner)
                <div class="tag-labels tag-label" style="background-color: var(--card-bg) !important;"> {{ $job_offer->jobofferstatus }} </div>
            @endif
        </div>
        @if($isJobSeeker)
        <div class="header-actions">
            <a href="{{ route('job-offers.apply.form', ['id' => $jobId]) }}" class="btn btn-apply">Apply Now</a>
            <button class="heart-btn {{ $isFav ? 'fav' : '' }}" data-id="{{ $jobId }}" onclick="toggleFavorite(this)" aria-label="Add to favorites"></button>
        </div>
        @elseif ($isOwner)
        <div class="job-offer-actions">
            @if($job_offer->isactive)
            <a href="{{ route('job-offers.edit', $job_offer->idoffer) }}" class=" btn btn-edit">
                <span style="display: flex; justify-content: center; align-items: center; gap: 3px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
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
                    <button type="submit" class="btn btn-close"><span><i class="fas fa-close"></i> Close</span></button>
                </form>
            @endif
            <form id="delete-job-offer-form-{{ $job_offer->idoffer }}"
                action="{{ route('job-offers.destroy', $job_offer->idoffer) }}" method="POST"
                style="display:inline;">
                @csrf
                @method('DELETE')

                <button type="button" class="btn btn-delete"
                    onclick="openDeleteJobOfferModal('{{ $jobId }}')">
                    <span><i class="fas fa-trash"></i> Delete</span>
                </button>
            </form>
        </div>
        @endif
    </div>
    <span style="font-size: 12px;">Applications accepted from {{ \Carbon\Carbon::parse($job_offer->startdate)->format('d M Y') }} to {{ \Carbon\Carbon::parse($job_offer->enddate)->format('d M Y') }}</span>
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

                <div style="margin-top: 1.5rem;">
                    <a href="{{ url('/profile/' . $job_offer->employer->user->id) }}" class="btn-view-profile">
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
@endpush