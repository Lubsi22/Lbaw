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
                {{-- Added data-labels and status badges for better UX and mobile responsiveness --}}
                <tr class="js-app-row">
                    <td data-label="Job Title">
                        <a href="{{ route('job-offers.show', $application->jobOffer->idoffer) }}">{{ $application->jobOffer->title }}</a>
                    </td>
                    <td data-label="Company"><a href="{{ route('profile.show.other', $application->jobOffer->employer->user->id) }}">{{ $application->jobOffer->employer->user->name }}</a></td>
                    <td data-label="Status">
                        @php
                        $status = $application->status;
                        $badgeClass = match ($status) {
                        'Sent' => 'js-app-badge-info',
                        'Reviewing' => 'js-app-badge-primary',
                        'Interviewing' => 'js-app-badge-warning',
                        'Accepted' => 'js-app-badge-success',
                        'Rejected' => 'js-app-badge-danger',
                        default => 'js-app-badge-secondary',
                        };
                        @endphp
                        <span class="js-app-badge {{ $badgeClass }}">{{ $status }}</span>
                    </td>
                    <td data-label="Applied At">{{ $application->timestamp ? $application->timestamp->format('Y-m-d') : 'N/A' }}</td>
                    <td data-label="Actions">
                        @if($application->status === 'Sent')
                        <form id="withdraw-form-{{ $application->idapplication }}"
                            action="{{ route('applications.destroy', $application->idapplication) }}"
                            method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="button"
                                class="js-app-btn js-app-btn-danger"
                                onclick="openWithdrawModal('{{$application->idapplication }}')">
                                Withdraw
                            </button>
                        </form>
                        @elseif($application->status === 'Accepted')
                        <a href="{{ route('jobseeker.applications.interview', $application->idapplication) }}" class="js-app-btn js-app-btn-primary">View Interview</a>
                        @elseif($view === 'rejected')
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

    <dialog id="js-withdraw-modal" class="js-modal">
        <div class="js-modal-content">
            <h3 class="js-modal-title">Withdraw Application?</h3>
            <p class="js-modal-text">Are you sure you want to withdraw this application? This action cannot be undone.</p>
            <div class="js-modal-actions">
                <button type="button" class="js-app-btn js-app-btn-secondary" onclick="closeWithdrawModal()">Cancel</button>
                <button type="button" class="js-app-btn js-app-btn-danger" onclick="confirmWithdraw()">Yes, Withdraw</button>
            </div>
        </div>
    </dialog>

    <script>
        let targetFormId = null;
        const modal = document.getElementById('js-withdraw-modal');

        function openWithdrawModal(applicationId) {
            // Store the ID of the form to submit
            targetFormId = 'withdraw-form-' + applicationId;
            // Show the modal
            modal.showModal();
        }

        function closeWithdrawModal() {
            targetFormId = null;
            modal.close();
        }

        function confirmWithdraw() {
            if (targetFormId) {
                // Find the form by the stored ID and submit it
                document.getElementById(targetFormId).submit();
            }
        }

        // Close modal by clicking outside it
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeWithdrawModal();
            }
        });
    </script>

</div>
@endsection