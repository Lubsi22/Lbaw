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
        <h1>Create New Job Offer</h1>
        <form action="{{ route('job-offers.store') }}" method="POST">
            @csrf
            <div class="field">
                <label for="title">Title *</label>
                <input type="text" name="title" id="title" placeholder="Title" required>
            </div>
            <div class="field">
                <label for="tag" class="field-label">Tag <span class="help-icon" onclick="toggleHelp('tag-help')">?</span></label>
                <input type="text" name="tag" id="tag" placeholder="Tag" required>
                <div id="tag-help" class="help-text">A short keyword for the job type, e.g., 'developer', 'designer'. Helps in search and categorization.</div>
            </div>
            <div class="field">
                <label for="details" class="field-label">Details <span class="help-icon" onclick="toggleHelp('details-help')">?</span></label>
                <textarea name="details" id="details" rows="3" placeholder="Details" required></textarea>
                <div id="details-help" class="help-text">A brief summary of the job position, highlighting key responsibilities.</div>
            </div>
            <div class="field">
                <label for="companyContext" class="field-label">Company Context <span class="help-icon" onclick="toggleHelp('companyContext-help')">?</span></label>
                <textarea name="companyContext" id="companyContext" rows="3" placeholder="Company Context" required></textarea>
                <div id="companyContext-help" class="help-text">Information about the company, its culture, and work environment.</div>
            </div>
            <div class="field">
                <label for="description" class="field-label">Description <span class="help-icon" onclick="toggleHelp('description-help')">?</span></label>
                <textarea name="description" id="description" rows="4" placeholder="Description" required></textarea>
                <div id="description-help" class="help-text">Detailed job description including tasks, skills required, and company benefits.</div>
            </div>
            <div class="field">
                <label for="listOfRequirements" class="field-label">List of Requirements (one per line) <span class="help-icon" onclick="toggleHelp('requirements-help')">?</span></label>
                <textarea name="listOfRequirements" id="listOfRequirements" rows="5" placeholder="Enter each requirement on a new line" required></textarea>
                <div id="requirements-help" class="help-text">List required skills, experience, or qualifications, one per line (e.g., '3+ years of PHP experience').</div>
            </div>
            <div class="field">
                <label for="listOfContacts" class="field-label">List of Contacts (one per line) <span class="help-icon" onclick="toggleHelp('contacts-help')">?</span></label>
                <textarea name="listOfContacts" id="listOfContacts" rows="3" placeholder="Enter each contact on a new line (e.g., email or phone)" required></textarea>
                <div id="contacts-help" class="help-text">Provide contact information for applicants, such as email addresses or phone numbers, one per line.</div>
            </div>
            <div class="field">
                <label for="salary" class="field-label">Salary (€) <span class="help-icon" onclick="toggleHelp('salary-help')">?</span></label>
                <input type="number" step="0.01" name="salary" id="salary" placeholder="Salary" required>
                <div id="salary-help" class="help-text">Enter the offered salary in euros. Use decimals for cents (e.g., 2500.00).</div>
            </div>
            <div class="field">
                <label for="schedule">Schedule *</label>
                <select name="schedule" id="schedule" required>
                    <option value="">Select Schedule</option>
                    <option value="Full-Time">Full-Time</option>
                    <option value="Part-Time">Part-Time</option>
                    <option value="Remote">Remote</option>
                    <option value="Hybrid">Hybrid</option>
                </select>
            </div>
            <div class="field">
                <label for="startDate">Start Date *</label>
                <input type="date" name="startdate" id="startdate" required>
            </div>
            <div class="field">
                <label for="endDate">End Date *</label>
                <input type="date" name="enddate" id="enddate" required>
            </div>
            <div class="form-actions">
                <a href="{{ route('job-offers.index') }}" class="buttons secondary">
                    Cancel
                </a>

                <input type="submit" class="buttons" value="Create Job Offer">
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleHelp(id) {
        var el = document.getElementById(id);
        if (el) {
            el.classList.toggle('show');
        }
    }
</script>
@endpush