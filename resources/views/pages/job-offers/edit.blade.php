@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/JobPostCreationForm.css') }}">

<style>
    .field-label {
        display: block !important;
    }

    .help-icon {
        cursor: pointer !important;
        color: #007bff !important;
        font-weight: bold !important;
        margin-left: 5px !important;
        display: inline-block !important;
    }

    .help-text {
        background-color: #f8f9fa !important;
        border: 1px solid #dee2e6 !important;
        border-radius: 4px !important;
        padding: 8px !important;
        margin-top: 5px !important;
        font-size: 0.9em !important;
        color: #495057 !important;
        display: none !important;
    }

    .help-text.show {
        display: block !important;
    }
</style>
@endpush

@section('content')
<div class="formPage">
    <div class="form-container">
        <h1>Edit Job Offer</h1>
        <form action="{{ route('job-offers.update', $jobOffer->idoffer) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="field">
                <label for="title">Title *</label>
                <input type="text" name="title" id="title" placeholder="Title" value="{{ old('title', $jobOffer->title) }}" required>
            </div>
            <div class="field">
                <label for="tag" class="field-label">Tag <span class="help-icon" onclick="toggleHelp('tag-help')">?</span></label>
                <input type="text" name="tag" id="tag" placeholder="Tag" value="{{ old('tag', $jobOffer->tag) }}">
                <div id="tag-help" class="help-text">A short keyword for the job type, e.g., 'developer', 'designer'. Helps in search and categorization.</div>
            </div>
            <div class="field">
                <label for="details" class="field-label">Details <span class="help-icon" onclick="toggleHelp('details-help')">?</span></label>
                <textarea name="details" id="details" rows="3" placeholder="Details">{{ old('details', $jobOffer->details) }}</textarea>
                <div id="details-help" class="help-text">A brief summary of the job position, highlighting key responsibilities.</div>
            </div>
            <div class="field">
                <label for="companyContext" class="field-label">Company Context <span class="help-icon" onclick="toggleHelp('companyContext-help')">?</span></label>
                <textarea name="companyContext" id="companyContext" rows="3" placeholder="Company Context">{{ old('companyContext', $jobOffer->companycontext) }}</textarea>
                <div id="companyContext-help" class="help-text">Information about the company, its culture, and work environment.</div>
            </div>
            <div class="field">
                <label for="description" class="field-label">Description <span class="help-icon" onclick="toggleHelp('description-help')">?</span></label>
                <textarea name="description" id="description" rows="4" placeholder="Description">{{ old('description', $jobOffer->description) }}</textarea>
                <div id="description-help" class="help-text">Detailed job description including tasks, skills required, and company benefits.</div>
            </div>
            <div class="field">
                <label for="listOfRequirements" class="field-label">List of Requirements (one per line) <span class="help-icon" onclick="toggleHelp('requirements-help')">?</span></label>
                <textarea name="listOfRequirements" id="listOfRequirements" rows="5" placeholder="Enter each requirement on a new line">{{ old('listOfRequirements', implode("\n", $jobOffer->listofrequirements ?? [])) }}</textarea>
                <div id="requirements-help" class="help-text">List required skills, experience, or qualifications, one per line (e.g., '3+ years of PHP experience').</div>
            </div>
            <div class="field">
                <label for="listOfContacts" class="field-label">List of Contacts (one per line) <span class="help-icon" onclick="toggleHelp('contacts-help')">?</span></label>
                <textarea name="listOfContacts" id="listOfContacts" rows="3" placeholder="Enter each contact on a new line (e.g., email or phone)">{{ old('listOfContacts', implode("\n", $jobOffer->listofcontacts ?? [])) }}</textarea>
                <div id="contacts-help" class="help-text">Provide contact information for applicants, such as email addresses or phone numbers, one per line.</div>
            </div>
            <div class="field">
                <label for="salary" class="field-label">Salary (€) <span class="help-icon" onclick="toggleHelp('salary-help')">?</span></label>
                <input type="number" step="0.01" name="salary" id="salary" placeholder="Salary" value="{{ old('salary', $jobOffer->salary) }}">
                <div id="salary-help" class="help-text">Enter the offered salary in euros. Use decimals for cents (e.g., 2500.00).</div>
            </div>
            <div class="field">
                <label for="schedule">Schedule *</label>
                <select name="schedule" id="schedule" required>
                    <option value="">Select Schedule</option>
                    <option value="Full-Time" {{ old('schedule', $jobOffer->schedule) == 'Full-Time' ? 'selected' : '' }}>Full-Time</option>
                    <option value="Part-Time" {{ old('schedule', $jobOffer->schedule) == 'Part-Time' ? 'selected' : '' }}>Part-Time</option>
                    <option value="Remote" {{ old('schedule', $jobOffer->schedule) == 'Remote' ? 'selected' : '' }}>Remote</option>
                    <option value="Hybrid" {{ old('schedule', $jobOffer->schedule) == 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                </select>
            </div>
            <div class="field">
                <label for="startdate">Start Date *</label>
                <input type="date" name="startdate" id="startdate" value="{{ old('startdate', $jobOffer->startdate ? $jobOffer->startdate->format('Y-m-d') : '') }}" required>
            </div>
            <div class="field">
                <label for="enddate">End Date *</label>
                <input type="date" name="enddate" id="enddate" value="{{ old('enddate', $jobOffer->enddate ? $jobOffer->enddate->format('Y-m-d') : '') }}" required>
            </div>
            <button type="submit" class="buttons">Update Job Offer</button>
            <a href="{{ route('job-offers.show', $jobOffer->idoffer) }}" class="buttons">Cancel</a>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleHelp(id) {
        var el = document.getElementById(id);
        el.style.display = el.style.display === 'none' ? 'block' : 'none';
    }
</script>
@endpush