@extends('layouts.admin')

@section('content')
<header>
    <h1>Appeal Unblock Requests</h1>
</header>

<div class="table-container">
    <table>
    <tr>
        <th>Email</th>
        <th>Status</th>
        <th>Date</th>
        <th>Action</th>
    </tr>
    @forelse($appeals as $appeal)
    <tr>
        <td>{{ $appeal->email }}</td>
        <td>
            {{ ucfirst($appeal->status) }}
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
        <td colspan="4" style="text-align: center; padding: 30px; font-weight: bold; color: #777;">
            No unblock requests found.
        </td>
    </tr>
    @endforelse
</table>
</div>
@endsection