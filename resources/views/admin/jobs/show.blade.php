@extends('layouts.admin')

@section('title', 'Job Offer #' . ($job->idoffer ?? $job->idOffer ?? ''))

@section('content')
<div style="margin-bottom: 1rem;">
    <a href="{{ url('/admin/jobs') }}" style="color: var(--text-light); text-decoration: none;">
        <i class="fas fa-arrow-left"></i> Back to Job Postings
    </a>
</div>

<div class="profile-header">
    <div class="user-info">
        <h1>{{ $job->title }}</h1>
        <div class="user-meta">
            <span>By: <a href="{{ url('/admin/users/' . ($job->idEmployer ?? $job->idemployer ?? $job->userid ?? $job->id ?? '')) }}">{{ $job->company_name ?? $job->name ?? $job->poster_name ?? 'Employer' }}</a></span>
            <span> • Expires: {{ isset($job->enddate) ? \Carbon\Carbon::parse($job->enddate)->toDateString() : (isset($job->endDate) ? \Carbon\Carbon::parse($job->endDate)->toDateString() : 'N/A') }}</span>
        </div>
    </div>
    <div class="action-buttons">
        @if($job->jobofferstatus == 'Approved')
            <form action="{{ url('/admin/jobs/' . $job->idoffer) }}" method="POST" onsubmit="return confirm('Delete this job offer?');" style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-delete">
                    <i class="fas fa-trash"></i> Delete Job Posting
                </button>
            </form>
            <a class="btn open-report-modal" style="margin-left:.5rem; background:#b45309; color:white;" href="#" data-idoffer="{{ $job->idoffer ?? $job->idOffer ?? '' }}">
                <i class="fas fa-flag"></i> Report
            </a>

        @elseif($job->jobofferstatus == 'Pending')
            <form action="{{ url('/admin/jobs/' . $job->idoffer . '/status') }}" method="POST" style="display:inline-block;">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="Approved">
                <button type="submit" class="btn btn-approve">
                    <i class="fas fa-check"></i> Approve Job Posting
                </button>
            </form>

            <form action="{{ url('/admin/jobs/' . $job->idoffer . '/status') }}" method="POST" style="display:inline-block; margin-left:.5rem;">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="Rejected">
                <button type="submit" class="btn btn-reject">
                    <i class="fas fa-times"></i> Reject Job Posting
                </button>
            </form>

        @else
            <form action="{{ url('/admin/jobs/' . $job->idoffer) }}" method="POST" onsubmit="return confirm('Delete this job offer?');" style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-delete">
                    <i class="fas fa-trash"></i> Delete Job Posting
                </button>
            </form>
        @endif
    </div>
</div>


<div class="detail-grid">
    <div class="detail-card">
        <h3>Job Details</h3>
        <hr style="margin: 1rem 0; border: 0; border-top: 1px solid #eee;">

        <div class="field-group">
            <label>Title</label>
            <div class="field-value">{{ $job->title }}</div>
        </div>

        <div class="field-group">
            <label>Description</label>
            <div style="background: #f9fafb; padding: 15px; border-radius: 6px; border: 1px solid #eee; line-height: 1.6;">
                {!! nl2br(e($job->description ?? $job->jobdescription ?? '')) !!}
            </div>
        </div>

        <div class="field-group">
            <label>Location</label>
            <div class="field-value">{{ $job->location ?? '' }}</div>
        </div>

        <div class="field-group">
            <label>Salary</label>
            <div class="field-value">{{ $job->salary ?? 'Not specified' }}</div>
        </div>
    </div>

    <div class="detail-card posted-by-card">
        <h3>Posted By</h3>
        <hr style="margin: 1rem 0; border: 0; border-top: 1px solid #eee;">
        <div class="field-group">
            <label>Name</label>
            <div class="field-value">{{ $job->company_name ?? $job->name ?? $job->poster_name ?? '' }}</div>
        </div>
        <div class="field-group">
            <label>Email</label>
            <div class="field-value">{{ $job->employer_email ?? $job->email ?? $job->user_email ?? '' }}</div>
        </div>
        <div class="field-group">
            <label>Employer ID</label>
            <div class="field-value">#{{ $job->idEmployer ?? $job->idemployer ?? $job->userid ?? $job->id ?? '' }}</div>
        </div>
        <div class="posted-by-footer" style="margin-top: 1rem;">
            @php $employerId = $job->idEmployer ?? $job->idemployer ?? $job->userid ?? $job->id ?? null; @endphp
            @if($employerId)
            <a href="{{ url('/admin/users/' . $employerId) }}" class="btn btn-primary view-employer-btn">
                <i class="fas fa-user"></i> View Employer Information
            </a>
            @endif
        </div>
    </div>
</div>
@endsection

@include('admin.reports.form')