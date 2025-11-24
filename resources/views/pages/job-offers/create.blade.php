@extends('layouts.app')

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
                <label for="tag">Tag</label>
                <input type="text" name="tag" id="tag" placeholder="Tag">
            </div>
            <div class="field">
                <label for="details">Details</label>
                <textarea name="details" id="details" rows="3" placeholder="Details"></textarea>
            </div>
            <div class="field">
                <label for="companyContext">Company Context</label>
                <textarea name="companyContext" id="companyContext" rows="3" placeholder="Company Context"></textarea>
            </div>
            <div class="field">
                <label for="description">Description</label>
                <textarea name="description" id="description" rows="4" placeholder="Description"></textarea>
            </div>
            <div class="field">
                <label for="listOfRequirements">List of Requirements (one per line)</label>
                <textarea name="listOfRequirements" id="listOfRequirements" rows="5" placeholder="Enter each requirement on a new line"></textarea>
            </div>
            <div class="field">
                <label for="listOfContacts">List of Contacts (one per line)</label>
                <textarea name="listOfContacts" id="listOfContacts" rows="3" placeholder="Enter each contact on a new line (e.g., email or phone)"></textarea>
            </div>
            <div class="field">
                <label for="salary">Salary (€)</label>
                <input type="number" step="0.01" name="salary" id="salary" placeholder="Salary">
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
                <input type="date" name="startDate" id="startDate" required>
            </div>
            <div class="field">
                <label for="endDate">End Date *</label>
                <input type="date" name="endDate" id="endDate" required>
            </div>
            <button type="submit" class="buttons">Create Job Offer</button>
            <a href="{{ route('profile.show') }}" class="buttons">Cancel</a>
        </form>
    </div>
</div>
@endsection