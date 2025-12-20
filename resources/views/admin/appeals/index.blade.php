@extends('layouts.admin')

@section('content')
<header>
    <h1>Appeal Unblock Requests</h1>
</header>

<div class="table-container">
    <table>
    <tr>
        <th>ID Appeal</th>
        <th>Email</th>
        <th>Status</th>
        <th>Date</th>
        <th>Action</th>
    </tr>
    @forelse($appeals as $appeal)
    <tr>
        <td>#{{ $appeal->idAppeal }}</td>
        <td>{{ $appeal->email }}</td>
        <td>
            @php
                $appealStatus = $appeal->status;

                if ($appeal->status === 'accepted') {
                    $appealLabel = "Accepted";
                    $badgeClass = 'active'; 
                } elseif ($appeal->status === 'pending') {
                    $appealLabel = "Pending";
                    $badgeClass = 'pending';
                } elseif ($appeal->status === 'rejected') {
                    $appealLabel = "Rejected";
                    $badgeClass = 'rejected';
                } 
            @endphp
            <span class="badge {{ $badgeClass }}">
                {{ $appealLabel }}
            </span>
        </td>
        <td>
            {{ \Carbon\Carbon::parse($appeal->created_at)->format('d M Y') }}
            <div style="font-size: 0.8rem; color: var(--text-light);">
                {{ \Carbon\Carbon::parse($appeal->created_at)->format('H:i') }}
            </div>
        </td>
        <td>
            <a href="{{ route('admin.appeals.show', $appeal->idAppeal) }}"class="btn btn-outline">View</a>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="5" style="text-align: center; padding: 30px; font-weight: bold; color: #777;">
            No unblock requests found.
        </td>
    </tr>
    @endforelse
</table>
</div>
@endsection