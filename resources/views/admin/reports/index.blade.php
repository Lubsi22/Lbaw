@extends('layouts.admin')

@section('title', 'Reports')

@section('content')
<header>
    <h1>Reports</h1>
</header>

<div class="table-container">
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
            @forelse($reports as $report)
            <tr>
                <td>#{{ $report->idreport }}</td>

                <td>{{ $report->user->id ?? '' }}</td>

                <td>
                    @if($report->user)
                        <a href="{{ url('/admin/users/' . $report->user->id) }}" 
                           style="font-weight: 600; color: var(--text-dark); text-decoration: none; border-bottom: 1px solid transparent; transition: border-color 0.2s;">
                            {{ $report->user->name ?? $report->idoffer->employer->name }}
                        </a>
                        <div style="font-size: 0.85rem; color: var(--text-light);">
                            {{ $report->user->userType ?? $report->user->usertype ?? '' }}
                        </div>
                    @else
                        <span style="color: var(--text-light);">Unknown User</span>
                    @endif
                </td>

                <td>
                    @if($report->idoffer)
                        <!-- Badge for Job -->
                        <span class="badge" style="background-color: #e0f2fe; color: #0369a1; margin-bottom: 3px; display:inline-block;">
                            Job Offer
                        </span>
                        <!-- Link to the Job -->
                        <div style="font-size: 0.9rem;">
                            <a href="{{ url('/admin/jobs/' . $report->idoffer) }}" style="color: var(--primary); text-decoration: none;">
                                {{ $report->jobOffer->title ?? ('Job #' . $report->idoffer) }}
                            </a>
                        </div>
                    @else
                        <!-- Badge for Profile -->
                        <span class="badge" style="background-color: #f3e8ff; color: #7e22ce;">
                            User Profile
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
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 30px; font-weight: bold; color: #777;">
                    No reports found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection