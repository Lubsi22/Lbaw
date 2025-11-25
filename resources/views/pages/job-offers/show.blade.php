@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/profileE.css') }}">
@endpush

@section('content')
<div class="profilePage">
    <header class="profile-header">
        <h1>{{ $job_offer->title }}</h1>
    </header>

    <form id="edit-form" action="{{ route('job-offers.update', $job_offer->idoffer) }}" method="POST" style="display: none;">
        @csrf
        @method('PUT')
        <div class="profile-container">
            <div class="left-column">
                <section class="about-section">
                    <h3>Title</h3>
                    <input type="text" name="title" value="{{ $job_offer->title }}" required>
                </section>
                <section class="about-section">
                    <h3>Tag</h3>
                    <input type="text" name="tag" value="{{ $job_offer->tag }}">
                </section>
                <section class="about-section">
                    <h3>Details</h3>
                    <textarea name="details" rows="3">{{ $job_offer->details }}</textarea>
                </section>
                <section class="about-section">
                    <h3>Company Context</h3>
                    <textarea name="companyContext" rows="3">{{ $job_offer->companycontext }}</textarea>
                </section>
                <section class="about-section">
                    <h3>Description</h3>
                    <textarea name="description" rows="4">{{ $job_offer->description }}</textarea>
                </section>
            </div>
            <div class="Mid-column">
                <section class="about-section">
                    <h3>Requirements</h3>
                    <textarea name="listOfRequirements" rows="5">{{ implode("\n", $job_offer->listofrequirements ?? []) }}</textarea>
                </section>
                <section class="about-section">
                    <h3>Contacts</h3>
                    <textarea name="listOfContacts" rows="3">{{ implode("\n", $job_offer->listofcontacts ?? []) }}</textarea>
                </section>
            </div>
            <div class="right-column">
                <section class="about-section">
                    <h3>Salary</h3>
                    <input type="number" step="0.01" name="salary" value="{{ $job_offer->salary }}">
                </section>
                <section class="about-section">
                    <h3>Schedule</h3>
                    <select name="schedule" required>
                        <option value="Full-Time" {{ $job_offer->schedule == 'Full-Time' ? 'selected' : '' }}>Full-Time</option>
                        <option value="Part-Time" {{ $job_offer->schedule == 'Part-Time' ? 'selected' : '' }}>Part-Time</option>
                        <option value="Remote" {{ $job_offer->schedule == 'Remote' ? 'selected' : '' }}>Remote</option>
                        <option value="Hybrid" {{ $job_offer->schedule == 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                    </select>
                </section>
                <section class="about-section">
                    <h3>Start Date</h3>
                    <input type="date" name="startDate" value="{{ $job_offer->startdate->format('Y-m-d') }}" required>
                </section>
                <section class="about-section">
                    <h3>End Date</h3>
                    <input type="date" name="endDate" value="{{ $job_offer->enddate->format('Y-m-d') }}" required>
                </section>
                <div class="job-offer-actions">
                    <button type="submit">Save</button>
                    <button type="button" onclick="toggleEdit()">Cancel</button>
                </div>
            </div>
        </div>
    </form>

    <div id="view-mode" class="profile-container">
        <div class="left-column">
            <section class="about-section">
                <h3>Tag</h3>
                <p>{{ $job_offer->tag }}</p>
            </section>

            <section class="about-section">
                <h3>Details</h3>
                <p>{{ $job_offer->details }}</p>
            </section>

            <section class="about-section">
                <h3>Company Context</h3>
                <p>{{ $job_offer->companycontext }}</p>
            </section>

            <section class="about-section">
                <h3>Description</h3>
                <p>{{ $job_offer->description }}</p>
            </section>
        </div>

        <div class="Mid-column">
            <section class="about-section">
                <h3>Requirements</h3>
                <ul>
                    @foreach($job_offer->listofrequirements ?? [] as $requirement)
                        <li>{{ $requirement }}</li>
                    @endforeach
                </ul>
            </section>

            <section class="about-section">
                <h3>Contacts</h3>
                <ul>
                    @foreach($job_offer->listofcontacts ?? [] as $contact)
                        <li>{{ $contact }}</li>
                    @endforeach
                </ul>
            </section>
        </div>

        <div class="right-column">
            <section class="about-section">
                <h3>Salary</h3>
                <p>{{ $job_offer->salary }}€</p>
            </section>

            <section class="about-section">
                <h3>Schedule</h3>
                <p>{{ $job_offer->schedule }}</p>
            </section>

            <section class="about-section">
                <h3>Dates</h3>
                <p><strong>Start:</strong> {{ $job_offer->startdate }}</p>
                <p><strong>End:</strong> {{ $job_offer->enddate }}</p>
            </section>

            @if(auth()->check() && auth()->user()->usertype == 'Employer' && auth()->user()->employer->idemployer == $job_offer->idemployer)
                <div class="job-offer-actions">
                    <a href="#" onclick="toggleEdit(); return false;" class="edit-btn">Edit</a>
                    <form action="{{ route('job-offers.destroy', $job_offer->idoffer) }}" method="POST" class="delete-form" onsubmit="return confirm('Are you sure you want to delete this job offer?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-btn">Delete</button>
                    </form>
                </div>
            @else
                <form action="{{ route('job-offers.destroy', $job_offer->idoffer) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this job offer?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete-btn">Delete</button>
                </form>
            @endif
        </div>
    </div>
</div>

<script>
function toggleEdit() {
    const viewMode = document.getElementById('view-mode');
    const editForm = document.getElementById('edit-form');
    const editBtn = document.querySelector('.edit-btn');

    if (viewMode.style.display === 'none') {
        viewMode.style.display = 'grid';
        editForm.style.display = 'none';
        editBtn.textContent = 'Edit';
    } else {
        viewMode.style.display = 'none';
        editForm.style.display = 'block';
        editBtn.textContent = 'Cancel Edit';
    }
}
</script>
@endsection
