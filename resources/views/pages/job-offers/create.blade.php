@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create New Job Offer</h1>
    <form action="{{ route('job-offers.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="title">Title *</label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="tag">Tag</label>
            <input type="text" name="tag" id="tag" class="form-control">
        </div>
        <div class="form-group">
            <label for="details">Details</label>
            <textarea name="details" id="details" class="form-control" rows="3"></textarea>
        </div>
        <div class="form-group">
            <label for="companyContext">Company Context</label>
            <textarea name="companyContext" id="companyContext" class="form-control" rows="3"></textarea>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" class="form-control" rows="4"></textarea>
        </div>
        <div class="form-group">
            <label for="listOfRequirements">List of Requirements (one per line)</label>
            <textarea name="listOfRequirements" id="listOfRequirements" class="form-control" rows="5" placeholder="Enter each requirement on a new line"></textarea>
        </div>
        <div class="form-group">
            <label for="listOfContacts">List of Contacts (one per line)</label>
            <textarea name="listOfContacts" id="listOfContacts" class="form-control" rows="3" placeholder="Enter each contact on a new line (e.g., email or phone)"></textarea>
        </div>
        <div class="form-group">
            <label for="salary">Salary (€)</label>
            <input type="number" step="0.01" name="salary" id="salary" class="form-control">
        </div>
        <div class="form-group">
            <label for="schedule">Schedule *</label>
            <select name="schedule" id="schedule" class="form-control" required>
                <option value="">Select Schedule</option>
                <option value="Full-Time">Full-Time</option>
                <option value="Part-Time">Part-Time</option>
                <option value="Remote">Remote</option>
                <option value="Hybrid">Hybrid</option>
            </select>
        </div>
        <div class="form-group">
            <label for="startDate">Start Date *</label>
            <input type="datetime-local" name="startDate" id="startDate" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="endDate">End Date *</label>
            <input type="datetime-local" name="endDate" id="endDate" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Create Job Offer</button>
        <a href="{{ route('profile.show') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection