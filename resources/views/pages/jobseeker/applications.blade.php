@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/ApplicationsTableJS.css') }}">
@endpush

@section('content')
<div class="js-app-container">
    <h1 class="js-app-heading">My Applications</h1>

    <div class="js-app-tabs-wrapper">
        <ul class="js-app-nav-tabs">
            <li class="js-app-nav-item">
                <a class="js-app-nav-link {{ $view === 'active' ? 'active' : '' }}" href="{{ route('jobseeker.applications', ['view' => 'active']) }}">Awaiting Approval</a>
            </li>
            <li class="js-app-nav-item">
                <a class="js-app-nav-link {{ $view === 'accepted' ? 'active' : '' }}" href="{{ route('jobseeker.applications', ['view' => 'accepted']) }}">Accepted</a>
            </li>
            <li class="js-app-nav-item">
                <a class="js-app-nav-link {{ $view === 'rejected' ? 'active' : '' }}" href="{{ route('jobseeker.applications', ['view' => 'rejected']) }}">Rejected</a>
            </li>
            <li class="js-app-nav-item">
                <a class="js-app-nav-link {{ $view === 'archived' ? 'active' : '' }}" href="{{ route('jobseeker.applications', ['view' => 'archived']) }}">Archived</a>
            </li>
        </ul>
    </div>

    @if($applications->isEmpty())
        <div class="js-app-empty-state">
            <p>Nothing to present.</p>
        </div>
    @else
    <div class="js-app-table-wrapper">
        <table class="js-app-table">
            <thead>
                <tr>
                    <th>Job Title</th>
                    <th>Company</th>
                    <th>Status</th>
                    <th>Applied At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($applications as $application)
                <tr class="js-app-row">
                    <td data-label="Job Title">
                        @if(!$application->jobOffer || $application->jobOffer->jobofferstatus === 'Closed' || !$application->jobOffer->isactive)
                            <span class="text-muted">Job no longer available</span>
                        @else
                            <a href="{{ route('job-offers.show', $application->jobOffer->idoffer) }}">
                                {{ $application->jobOffer->title }}
                            </a>
                        @endif
                    </td>
                    
                    <td data-label="Company">
                        @if(!$application->jobOffer || $application->jobOffer->jobofferstatus === 'Closed' || !$application->jobOffer->isactive)
                            <span class="text-muted">N/A</span>
                        @else
                            <a href="{{ route('profile.show.other', $application->jobOffer->employer->user->id) }}">
                                {{ $application->jobOffer->employer->user->name }}
                            </a>
                        @endif
                    </td>
                    
                    <td data-label="Status">
                        @php
                        $isArchived = !$application->jobOffer || ($application->jobOffer->jobofferstatus === 'Closed' || !$application->jobOffer->isactive);
                        $currentStatus = $isArchived ? 'Archived' : $application->status;
                        $badgeClass = match ($currentStatus) {
                        'Sent' => 'js-app-badge-info',
                        'Reviewing' => 'js-app-badge-primary',
                        'Interviewing' => 'js-app-badge-warning',
                        'Accepted' => 'js-app-badge-success',
                        'Rejected' => 'js-app-badge-danger',
                        'Archived'     => 'js-app-badge-secondary',
                        default => 'js-app-badge-secondary',
                        };
                        @endphp
                        <span class="js-app-badge {{ $badgeClass }}">{{ $currentStatus }}</span>
                    </td>
                    <td data-label="Applied At">{{ $application->timestamp ? $application->timestamp->format('Y-m-d') : 'N/A' }}</td>
                    <td data-label="Actions">
                        @if(!$application->jobOffer || $currentStatus === 'Archived')
                        {{-- DELETE BUTTON --}}
                        <form action="{{ route('jobseeker.applications.hide', $application->idapplication) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="js-app-btn js-app-btn-secondary">Delete</button>
                        </form>

                        @elseif($application->status === 'Sent')

                            {{-- VIEW BUTTON --}}
                            <button type="button"
                                class="js-app-btn js-app-btn-secondary"
                                data-description="{{ $application->briefdescription }}"
                                data-cv-path="{{ asset('storage/' . $application->cvimagepath) }}"
                                onclick="openViewModal(this)">
                                View
                            </button>

                            {{-- EDIT BUTTON --}}
                            <button type="button"
                                class="js-app-btn js-app-btn-primary"
                                data-description="{{ $application->briefdescription }}"
                                data-update-url="{{ route('jobseeker.applications.update', $application->idapplication) }}"
                                onclick="openEditModal(this)">
                                Edit
                            </button>

                            {{-- WITHDRAW BUTTON --}}
                            <form id="withdraw-form-{{ $application->idapplication }}"
                                action="{{ route('applications.destroy', $application->idapplication) }}"
                                method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                    class="js-app-btn js-app-btn-danger"
                                    onclick="openWithdrawModal('{{$application->idapplication }}')">
                                    Withdraw
                                </button>
                            </form>

                            @elseif($application->status === 'Accepted')
                                <a href="{{ route('applications.interview', $application->idapplication) }}" class="js-app-btn js-app-btn-primary">View Interview</a>

                        @else
                        <form action="{{ route('jobseeker.applications.hide', $application->idapplication) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="js-app-btn js-app-btn-secondary">Delete</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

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

            {{-- Error Handling for Modal Re-opening --}}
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
                    const modal = document.getElementById('js-edit-modal');
                    if(modal) modal.showModal();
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
                    <p id="js-view-cv-error" class="js-hidden" style="color: #dc3545; font-weight: 600; padding: 40px 0;">
                        Your CV can't be loaded or file not found.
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

    <script>
        document.addEventListener('DOMContentLoaded', () => {

            let targetFormId = null;
            const withdrawModal = document.getElementById('js-withdraw-modal');
            const viewModal = document.getElementById('js-view-modal');
            const editModal = document.getElementById('js-edit-modal');

            //  Universal Close on Backdrop Click
            document.querySelectorAll('.js-modal').forEach(el => {
                el.addEventListener('click', (event) => {
                    if (event.target === el) {
                        el.close();
                    }
                });
            });

            // --- Withdraw Modal Logic ---
            window.openWithdrawModal = function(applicationId) {
                targetFormId = 'withdraw-form-' + applicationId;
                if(withdrawModal) withdrawModal.showModal();
            };

            window.confirmWithdraw = function() {
                if (targetFormId) {
                    const form = document.getElementById(targetFormId);
                    if(form) form.submit();
                }
            };

            if(withdrawModal) {
                withdrawModal.addEventListener('close', () => {
                    targetFormId = null;
                });
            }


            // --- Edit Modal Logic ---
            const editForm = document.getElementById('js-edit-form');
            const editDescInput = document.getElementById('js-edit-description');

            window.openEditModal = function(btn) {
                const description = btn.getAttribute('data-description');
                const updateUrl = btn.getAttribute('data-update-url');

                if(editDescInput) editDescInput.value = description;
                if(editForm) editForm.action = updateUrl;
                if(editModal) editModal.showModal();
            };


            // --- View Modal Logic ---
            const viewDescriptionEl = document.getElementById('js-view-description');
            const viewCvImgEl = document.getElementById('js-view-cv-img');
            const viewCvIframeEl = document.getElementById('js-view-cv-iframe');
            const viewCvLinkEl = document.getElementById('js-view-cv-link');
            const viewCvErrorEl = document.getElementById('js-view-cv-error');
            const viewCvActionsEl = document.getElementById('js-view-cv-actions');

            window.openViewModal = function(buttonElement) {
                const description = buttonElement.getAttribute('data-description');
                const cvPath = buttonElement.getAttribute('data-cv-path');

                // 1. Reset & Set Text
                viewDescriptionEl.textContent = description;
                viewCvLinkEl.href = cvPath;

                viewCvImgEl.classList.add('js-hidden');
                viewCvIframeEl.classList.add('js-hidden');
                viewCvErrorEl.classList.add('js-hidden');
                viewCvActionsEl.classList.add('js-hidden');

                // 2. Validate Path
                if (!cvPath || cvPath.endsWith('/storage/') || cvPath === "") {
                    viewCvErrorEl.classList.remove('js-hidden');
                    viewModal.showModal();
                    return;
                }

                // 3. Determine File Type
                viewCvActionsEl.classList.remove('js-hidden');
                const ext = cvPath.split('.').pop().toLowerCase();

                if (ext === 'pdf') {
                    viewCvIframeEl.src = cvPath;
                    viewCvIframeEl.classList.remove('js-hidden');
                } else if (['jpg', 'jpeg', 'png', 'gif'].includes(ext)) {
                    viewCvImgEl.src = cvPath;
                    viewCvImgEl.classList.remove('js-hidden');

                    // Handle broken images naturally without fetch
                    viewCvImgEl.onerror = function() {
                        viewCvImgEl.classList.add('js-hidden');
                        viewCvErrorEl.classList.remove('js-hidden');
                    };
                } else {
                    viewCvErrorEl.textContent = "Preview not available for this format.";
                    viewCvErrorEl.classList.remove('js-hidden');
                }

                viewModal.showModal();
            }

            if(viewModal) {
                viewModal.addEventListener('close', () => {
                    // Reset sources on close to stop video/audio/iframe if applicable
                    setTimeout(() => {
                        viewCvImgEl.src = '';
                        viewCvIframeEl.src = '';
                    }, 200);
                });
            }
        });
    </script>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/applicationActions.js') }}"></script>
@endpush