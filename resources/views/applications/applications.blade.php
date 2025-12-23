@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/ApplicationsTableJS.css') }}">
@endpush

@section('content')

<div class="js-app-container">

    <h1 class="js-app-heading">Applications</h1>

    <div class="js-app-tabs-wrapper">
        <ul class="js-app-nav-tabs">
            <li class="js-app-nav-item">
                <a class="js-app-nav-link {{ $view === 'pending' ? 'active' : '' }}"
                    href="{{ route('applications.show', ['view' => 'pending']) }}">
                    Pending
                </a>
            </li>
            <li class="js-app-nav-item">
                <a class="js-app-nav-link {{ $view === 'accepted' ? 'active' : '' }}"
                    href="{{ route('applications.show', ['view' => 'accepted']) }}">
                    Accepted
                </a>
            </li>
            <li class="js-app-nav-item">
                <a class="js-app-nav-link {{ $view === 'rejected' ? 'active' : '' }}"
                    href="{{ route('applications.show', ['view' => 'rejected']) }}">
                    Rejected
                </a>
            </li>

            <li class="js-app-nav-item">
                <a class="js-app-nav-link {{ $view === 'archived' ? 'active' : '' }}"
                    href="{{ route('applications.show', ['view' => 'archived']) }}">
                    Archived
                </a>
            </li>
        </ul>
    </div>

    @if ($applications->isEmpty())
        <div class="js-app-empty-state">
            <p>No applications found.</p>
        </div>
    @else
        <div class="js-app-table-wrapper">
            <table class="js-app-table">
                <thead>
                    <tr>
                        <th>Job Title</th>
                        <th>Applicant</th>
                        <th>Status</th>
                        <th>Applied At</th>
                        <th>Change Requests</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($applications as $application)
                    <tr class="js-app-row">

                    <td data-label="Job Title">
                        @if($application->jobOffer)
                            <a href="{{ route('job-offers.show', $application->jobOffer->idoffer) }}">
                                {{ $application->jobOffer->title }}
                            </a>
                        @else
                            <span class="text-muted">Job no longer available</span>
                        @endif
                    </td>

                        <td data-label="Applicant">
                            <a href="{{ route('profile.show.other', $application->jobSeeker->user->id) }}">
                                {{ $application->jobSeeker->user->name }}
                            </a>
                        </td>

                    <td data-label="Status">
                        @php
                        $currentStatus = (!$application->jobOffer || $application->jobOffer->jobofferstatus === 'Closed') ? 'Archived' : $application->status;

                        $badgeClass = match ($currentStatus) {
                        'Accepted' => 'js-app-badge-success',
                        'Rejected' => 'js-app-badge-danger',
                        'Archived' => 'js-app-badge-secondary',
                        default => 'js-app-badge-info'
                        };
                        @endphp

                        <span class="js-app-badge {{ $badgeClass }}">
                            @if(!$application->jobOffer || $application->jobOffer->jobofferstatus === 'Closed')
                            Archived
                            @elseif ( $application->status === "Sent")
                            Waiting Approval
                            @else
                            {{ $application->status }}
                            @endif
                        </span>
                    </td>

                        <td data-label="Applied At">
                            {{ optional($application->timestamp)->format('Y-m-d') }}
                        </td>

                        <td data-label="Change Requests">
                            @if ($application->status === 'Accepted' && $application->scheduledInterview)
                                @php
                                    $pendingChanges = $application->scheduledInterview->changeRequests()->where('status', 'Pending')->count();
                                @endphp
                                @if($pendingChanges > 0)
                                    <span class="js-app-badge js-app-badge-warning">{{ $pendingChanges }} Pending</span>
                                @else
                                    <span class="js-info-muted">None</span>
                                @endif
                            @else
                                <span class="js-info-muted">N/A</span>
                            @endif
                        </td>

                    <td data-label="Actions">
                        @if ($application->status === 'Accepted' && !$application->status === 'Archived')
                        <button type="button"
                            class="js-app-btn js-app-btn-secondary"
                            data-description="{{ $application->briefdescription }}"
                            data-cv-path="{{ asset('storage/' . $application->cvimagepath) }}"
                            onclick="openViewModal(this)">
                            View
                        </button>
                        <a href="{{ route('applications.interview', $application->idapplication) }}"
                            class="js-app-btn js-app-btn-primary">
                            View Interview
                        </a>
                        @elseif ($application->status === 'Rejected')
                        <button type="button"
                            class="js-app-btn js-app-btn-secondary"
                            data-description="{{ $application->briefdescription }}"
                            data-cv-path="{{ asset('storage/' . $application->cvimagepath) }}"
                            onclick="openViewModal(this)">
                            View
                        </button>

                        @elseif (!$application->jobOffer || $currentStatus === 'Archived')
                        <button type="button"
                            class="js-app-btn js-app-btn-secondary"
                            data-description="{{ $application->briefdescription }}"
                            data-cv-path="{{ asset('storage/' . $application->cvimagepath) }}"
                            onclick="openViewModal(this)">
                            View
                        </button>

                        @else
                        <button type="button"
                            class="js-app-btn js-app-btn-secondary"
                            data-description="{{ $application->briefdescription }}"
                            data-cv-path="{{ asset('storage/' . $application->cvimagepath) }}"
                            onclick="openViewModal(this)">
                            View
                        </button>

                        <a href="{{ route('applications.accept.form', $application->idapplication) }}"
                            class="js-app-btn js-app-btn-primary">
                            Accept
                        </a>

                                <form action="{{ route('applications.reject', $application->idapplication) }}"
                                    method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="js-app-btn js-app-btn-danger">
                                        Reject
                                    </button>
                                </form>
                            @endif
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{-- VIEW MODAL --}}
    <dialog id="js-view-modal" class="js-modal js-modal-lg">
        <div class="js-modal-content">
            <h3 class="js-modal-title">Application Details</h3>

            <div class="js-modal-body">
                <div class="js-app-details-grid">

                    <div class="js-modal-sidebar">
                        <span class="js-modal-label">Applicant Description</span>
                        <div id="js-view-description" class="js-modal-description-text"></div>

                        <div id="js-view-cv-actions" class="js-hidden">
                            <span class="js-modal-label">Tools</span>
                            <a id="js-view-cv-link" target="_blank" class="js-app-btn js-app-btn-secondary" style="width: 100%;">
                                Open in New Tab
                            </a>
                        </div>
                    </div>

                    <div class="js-modal-main">
                        <span class="js-modal-label">Submitted CV</span>
                        <div class="js-cv-container">
                            <p id="js-view-cv-error" class="js-hidden" style="color:#dc3545; font-weight:600; padding: 20px;">
                                CV could not be loaded.
                            </p>
                            <img id="js-view-cv-img" class="js-modal-cv-img js-hidden" alt="CV Preview">
                            <iframe id="js-view-cv-iframe" class="js-modal-cv-iframe js-hidden"></iframe>
                        </div>
                    </div>

                </div>
            </div>

            <div class="js-modal-actions js-mt-4">
                <button type="button" class="js-app-btn js-app-btn-secondary" onclick="document.getElementById('js-view-modal').close()">
                    Close
                </button>
            </div>
        </div>
    </dialog>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const viewModal = document.getElementById('js-view-modal');
        const viewDescriptionEl = document.getElementById('js-view-description');
        const viewCvImgEl = document.getElementById('js-view-cv-img');
        const viewCvIframeEl = document.getElementById('js-view-cv-iframe');
        const viewCvLinkEl = document.getElementById('js-view-cv-link');
        const viewCvErrorEl = document.getElementById('js-view-cv-error');
        const viewCvActionsEl = document.getElementById('js-view-cv-actions');

        // Make function globally available for the onclick attribute
        window.openViewModal = function(btn) {
            const description = btn.dataset.description || 'No description provided.';
            const cvPath = btn.dataset.cvPath;

            // Reset UI
            viewCvImgEl.classList.add('js-hidden');
            viewCvIframeEl.classList.add('js-hidden');
            viewCvErrorEl.classList.add('js-hidden');
            viewCvActionsEl.classList.add('js-hidden');
            viewDescriptionEl.textContent = description;

            // Validation: Check if path is empty or just points to root storage
            if (!cvPath || cvPath.endsWith('/storage/') || cvPath === "") {
                viewCvErrorEl.classList.remove('js-hidden');
                viewModal.showModal();
                return;
            }

            viewCvLinkEl.href = cvPath;

            // Use fetch to validate CV existence before displaying
            fetch(cvPath, { method: 'HEAD' })
                .then(res => {
                    if (!res.ok) throw new Error();

                    viewCvActionsEl.classList.remove('js-hidden');
                    const ext = cvPath.split('.').pop().toLowerCase();

                    if (ext === 'pdf') {
                        viewCvIframeEl.src = cvPath;
                        viewCvIframeEl.classList.remove('js-hidden');
                    } else if (['jpg', 'jpeg', 'png', 'gif'].includes(ext)) {
                        viewCvImgEl.src = cvPath;
                        viewCvImgEl.classList.remove('js-hidden');
                    } else {
                        viewCvErrorEl.textContent = "Format not supported for preview.";
                        viewCvErrorEl.classList.remove('js-hidden');
                    }
                })
                .catch(() => {
                    viewCvErrorEl.classList.remove('js-hidden');
                });

            viewModal.showModal();
        };

        // Close on backdrop click
        viewModal.addEventListener('click', e => {
            if (e.target === viewModal) viewModal.close();
        });
    });
</script>
@endsection