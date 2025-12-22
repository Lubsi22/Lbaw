@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/Profile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ApplicationsTableJS.css') }}">
@endpush

@section('content')
    <div class="profile-page-wrapper">

        <div class="profile-page-header">
            <div class="profile-page-header-content">
                <h1>{{ $user->name ?? 'Company Profile' }}</h1>
                @if ($isOwner)
                    <a href="{{ route('profile.edit') }}" class="profile-edit-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
                    @if($profileP)
                        <img class="profile-avatar-img" src="{{ Storage::url($profileP) }}">
                    @else
                        <div class="profile-avatar-placeholder">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                    @endif
                </div>
                <h2 class="profile-user-name">{{ $user->name ?? 'Company Name' }}</h2>
                <p class="profile-user-handle">{{ '@' . $user->username }}</p>
                <div class="profile-badges">
                    <span class="profile-badge">{{ $user->location ?? 'Location' }}</span>
                    <!--<span class="profile-badge">{{ $user->userStatus ?? 'Status' }}</span>-->
                </div>
            </div>

            <div class="profile-content-card">
                <h3>About Us</h3>
                <p class="profile-about-text">{{ $employer->aboutus ?? 'No information provided.' }}</p>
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
                        <span class="value">{{ $user->email ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>

        </div>

        <div class="profile-bottom-container">

            <section class="profile-content-card">
                <h3>CEO</h3>
                <p>{{ $employer->ceo ?? 'Not listed' }}</p>
            </section>

            <section class="profile-content-card">
                <h3>CHRO</h3>
                <p>{{ $employer->chro ?? 'Not listed' }}</p>
            </section>

            <section class="profile-content-card">
                <h3>Headquarters</h3>
                <p>{{ $employer->headquarters ?? 'Not listed' }}</p>
            </section>

            <section class="profile-content-card">
                <h3>Revenue</h3>
                <p>{{ $employer->revenue ?? 'N/A' }}€</p>
            </section>

            <section class="profile-content-card">
                <h3>Active Job Offers</h3>
                @if($job_offers->count() > 0)
                    <ul class="profile-bullet-list">
                        @foreach($job_offers as $job_offer)
                            <li class="job-offer-item">
                                <div class="name-badge" style="display: flex; flex-direction: row; gap: 5px; align-items: center;">
                                    <a href="{{ route('job-offers.show', $job_offer->idoffer) }}" class="profile-external-link">
                                        {{ $job_offer->title }} - {{ $job_offer->salary }}€
                                    </a>
                                    @if($isOwner)
                                    <div class="profile-badge"> {{ $job_offer->jobofferstatus }} </div>
                                    @endif
                                </div>
                                @if ($isOwner)
                                    <div class="job-offer-actions">
                                        @if($job_offer->isactive)
                                        <a href="{{ route('job-offers.edit', $job_offer->idoffer) }}" class="js-app-btn js-app-btn-primary">Edit</a>
                                            <form action="{{ route('job-offers.close', $job_offer->idoffer) }}" method="POST"
                                                style="display:inline;"
                                                onsubmit="return confirm('Are you sure you want to close this job offer?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="js-app-btn js-app-btn-close">Close</button>
                                            </form>
                                        @endif
                                        <form id="delete-job-offer-form-{{ $job_offer->idoffer }}"
                                            action="{{ route('job-offers.destroy', $job_offer->idoffer) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')

                                            <button type="button" class="js-app-btn js-app-btn-delete"
                                                onclick="openDeleteJobOfferModal('{{ $job_offer->idoffer }}')">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted">No active job offers.</p>
                @endif
                @if ($isOwner)
                    <a href="{{ route('job-offers.create') }}" class="profile-edit-btn employer-action-btn"
                        style="margin-top: 1rem;">
                        Create New Job Offer
                    </a>
                @endif


            </section>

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