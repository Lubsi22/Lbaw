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
                <th>Report</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reports as $report)
            <tr>
                <td>#{{ $report->idreport }}</td>

                <td>{{ $report->user_id ?? '' }}</td>

                <td>
                    @if(!empty($report->user_id))
                        <a href="{{ url('/admin/users/' . $report->user_id) }}" 
                           style="font-weight: 600; color: var(--text-dark); text-decoration: none; border-bottom: 1px solid transparent; transition: border-color 0.2s;">
                            {{ $report->user_name }}
                        </a>
                        <div style="font-size: 0.85rem; color: var(--text-light);">
                            {{ $report->usertype }}
                        </div>
                    @else
                        <span style="color: var(--text-light);">Unknown User</span>
                    @endif
                </td>

                <td>
                    @if(!empty($report->idoffer))
                        <!-- Badge for Job -->
                        <span class="badge" style="background-color: #e0f2fe; color: #0369a1; margin-bottom: 3px; display:inline-block;">
                            Job Offer
                        </span>
                        <!-- Link to the Job -->
                        <div style="font-size: 0.9rem;">
                            <a href="{{ url('/admin/jobs/' . $report->idoffer) }}" style="color: var(--primary); text-decoration: none;">
                                {{ $report->job_title ?? ('Job #' . $report->idoffer) }}
                            </a>
                        </div>
                    @else
                        <!-- Badge for Profile -->
                        <span class="badge" style="background-color: #f3e8ff; color: #7e22ce;">
                            Profile
                        </span>
                    @endif
                </td>

                <td>
                    <a href="{{ url('/admin/reports/' . $report->idreport) }}" 
                       style="color: var(--text-dark); font-weight: 500; text-decoration: none;">
                        {{ $report->title ?? 'Untitled Report' }}
                    </a>
                </td>

                <td>
                    {{ \Carbon\Carbon::parse($report->timestamp)->format('d M Y') }}
                    <div style="font-size: 0.8rem; color: var(--text-light);">
                        {{ \Carbon\Carbon::parse($report->timestamp)->format('H:i') }}
                    </div>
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