@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/Profile.css') }}">
<style>
    .manage-jobs-container {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 1rem;
    }
    .job-offer-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem;
        background: #fff;
        border-radius: 8px;
        margin-bottom: 1rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
</style>
@endpush

@section('content')
<div class="manage-jobs-container">
    <div class="profile-page-header">
        <div class="profile-page-header-content">
            <h1>Manage Your Job Offers</h1>
            <a href="{{ route('job-offers.create') }}" class="profile-edit-btn">
                + Post New Job
            </a>
        </div>
    </div>

    <section class="profile-content-card" style="margin-top: 2rem;">
        @if($job_offers->count() > 0)
            <ul class="profile-bullet-list">
                @foreach($job_offers as $job_offer)
                <li class="job-offer-item">
                    <div class="job-info">
                        <a href="{{ route('job-offers.show', $job_offer->idoffer) }}" class="profile-external-link" style="font-size: 1.2rem; font-weight: 700;">
                            {{ $job_offer->title }}
                        </a>
                        <p class="text-muted" style="margin: 0.5rem 0 0 0;">
                            Salary: {{ $job_offer->salary }}€ | 
                            Status: <span class="{{ $job_offer->isactive ? 'text-success' : 'text-danger' }}">
                                {{ $job_offer->isactive ? 'Active' : 'Inactive' }}
                            </span>
                        </p>
                    </div>

                    <div class="job-offer-actions">
                        <a href="{{ route('job-offers.edit', $job_offer->idoffer) }}" class="edit-btn">Edit</a>
                        
                        @if($job_offer->isactive)
                        <form action="{{ route('job-offers.close', $job_offer->idoffer) }}" method="POST" style="display:inline;">
                            @csrf @method('PATCH')
                            <button type="submit" class="close-btn" onclick="return confirm('Close this listing?')">Close</button>
                        </form>
                        @endif

                        <form action="{{ route('job-offers.destroy', $job_offer->idoffer) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="delete-btn" onclick="return confirm('Delete permanently?')">Delete</button>
                        </form>
                    </div>
                </li>
                @endforeach
            </ul>
        @else
            <div style="text-align: center; padding: 3rem;">
                <p class="text-muted">You haven't posted any job offers yet.</p>
                <a href="{{ route('job-offers.create') }}" class="profile-edit-btn" style="display: inline-block; margin-top: 1rem;">Create your first post</a>
            </div>
        @endif
    </section>
</div>
@endsection