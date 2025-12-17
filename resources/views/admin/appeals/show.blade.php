@extends('layouts.admin')

@section('content')
<div style="margin-bottom: 1rem;">
    <a href="{{ url('/admin/appeals') }}" style="color: var(--text-light); text-decoration: none;">
        <i class="fas fa-arrow-left"></i> Back to Users
    </a>
</div>

<div class="detail-grid">
    <div class="detail-card">
        <h2>Appeal Details</h2>

        <p><strong>Email:</strong> {{ $appeal->email }}</p>
        <p><strong>Message:</strong></p>
        <p>{{ $appeal->message }}</p>
        <p><strong>Status:</strong> {{ ucfirst($appeal->status) }}</p>
        
        @if($appeal->status === 'pending')
        <div class="action-buttons">
            <form method="POST" action="{{ route('admin.appeals.accept', $appeal->idAppeal) }}">
                @csrf
                <button class="btn" style="background-color: #166534; color: white; margin-bottom: 1rem;"> <i class="fas fa-check"></i>Accept & Unblock</button>
            </form>
            <form method="POST" action="{{ route('admin.appeals.reject', $appeal->idAppeal) }}">
                @csrf
                <button class="btn btn-delete" > <i class="fas fa-trash"> </i>Reject</button>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
