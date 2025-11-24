@extends('layouts.admin')

@section('title', 'Reports')

@section('content')
<header>
    <h1>Reports</h1>
</header>

<div class="table-container">
    @if(empty($reports) || count($reports) === 0)
    <div class="detail-card">
        <p>No reports found.</p>
    </div>
    @else
    <table>
        <thead>
            <tr>
                <th>Report ID</th>
                <th>User ID</th>
                <th>User Name</th>
                <th>Type</th>
                <th>Report Title</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reports as $report)
            <tr>
                <td>#{{ $report->idreport }}</td>

                <td>{{ $report->user_id }}</td>

                <td>
                    <a href="{{ url('/admin/users/' . $report->user_id) }}" style="color: var(--text-dark); text-decoration: underline;">
                        {{ $report->user_name }}
                    </a>
                </td>

                <td class="type-cell">
                    {{ ucwords(str_replace('_', ' ', strtolower($report->usertype ?? ''))) }}
                </td>

                <td>
                    <a href="{{ url('/admin/reports/' . $report->idreport) }}"
                        style="color: var(--primary); font-weight: 600; text-decoration: none;">
                        {{ $report->title ?? 'Untitled Report' }}
                    </a>
                </td>

                <td>
                    {{ \Carbon\Carbon::parse($report->timestamp)->format('d M Y, H:i') }}
                </td>

                <td>
                    @if($report->idadmin)
                    <span class="badge active">Handled</span>
                    @else
                    <span class="badge blocked">Pending</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection