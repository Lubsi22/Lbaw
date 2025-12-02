@extends('layouts.app')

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
                <label for="tag">Tag</label>
                <input type="text" name="tag" id="tag" placeholder="Tag" value="{{ old('tag', $jobOffer->tag) }}">
            </div>
            <div class="field">
                <label for="details">Details</label>
                <textarea name="details" id="details" rows="3" placeholder="Details">{{ old('details', $jobOffer->details) }}</textarea>
            </div>
            <div class="field">
                <label for="companyContext">Company Context</label>
                <textarea name="companyContext" id="companyContext" rows="3" placeholder="Company Context">{{ old('companyContext', $jobOffer->companycontext) }}</textarea>
            </div>
            <div class="field">
                <label for="description">Description</label>
                <textarea name="description" id="description" rows="4" placeholder="Description">{{ old('description', $jobOffer->description) }}</textarea>
            </div>
            <div class="field">
                <label for="listOfRequirements">List of Requirements (one per line)</label>
                <textarea name="listOfRequirements" id="listOfRequirements" rows="5" placeholder="Enter each requirement on a new line">{{ old('listOfRequirements', implode("\n", $jobOffer->listofrequirements ?? [])) }}</textarea>
            </div>
            <div class="field">
                <label for="listOfContacts">List of Contacts (one per line)</label>
                <textarea name="listOfContacts" id="listOfContacts" rows="3" placeholder="Enter each contact on a new line (e.g., email or phone)">{{ old('listOfContacts', implode("\n", $jobOffer->listofcontacts ?? [])) }}</textarea>
            </div>
            <div class="field">
                <label for="salary">Salary (€)</label>
                <input type="number" step="0.01" name="salary" id="salary" placeholder="Salary" value="{{ old('salary', $jobOffer->salary) }}">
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