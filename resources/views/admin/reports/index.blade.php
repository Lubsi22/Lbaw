@extends('layouts.admin')

@section('title', 'Reports')

@section('content')
<header>
    <h1>Reports</h1>
</header>

<div class="admin-faceted-search-container">
    <div class="search-sidebar">
        <form id="faceted-search-form" action="{{ url('/admin/reports') }}" method="GET">
            
            <div class="filter-group">
                <label for="status-filter">Status</label>
                <select id="status-filter" name="status" class="filter-select" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="handled" {{ request('status') == 'handled' ? 'selected' : '' }}>Handled</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="type-filter">Type</label>
                <select id="type-filter" name="type" class="filter-select" onchange="this.form.submit()">
                    <option value="">All Types</option>
                    <option value="job_offer" {{ request('type') == 'job_offer' ? 'selected' : '' }}>Job Offer</option>
                    <option value="profile" {{ request('type') == 'profile' ? 'selected' : '' }}>Profile</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="user-id-input">User ID</label>
                <input type="text" id="user-id-input" name="user_id" placeholder="User ID" class="search-input" value="{{ request('user_id') }}">
            </div>

            <div class="filter-group">
                <label for="date-input">Date</label>
                <input type="date" id="date-input" name="timestamp" class="search-input" value="{{ request('timestamp') }}">
            </div>

            <div style="grid-column: 1 / -1; display: flex; gap: 15px; align-items: flex-end;">
                
                <div class="filter-group" style="flex-grow: 1; margin-bottom: 0;">
                    <label for="search-input">Search</label>
                    <input type="text" id="search-input" name="search" placeholder="Search Reports by Title or ID..." class="search-input" value="{{ request('search') }}">
                </div>

                <button type="submit" class="apply-filters-btn" style="width: auto; min-width: 120px;">Search</button>
                <a href="{{ url('/admin/reports') }}" class="btn btn-outline" style="text-decoration: none; line-height: 2.4;">Clear</a>
            </div>

        </form>
    </div>

    <div class="search-results">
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
                        <td>{{ $report->jobOffer->employer->idemployer ?? $report->user->id ?? '' }}</td>
                        <td>
                            @if($report->user || $report->jobOffer)
                                <a href="{{ url('/admin/users/' . ($report->user->id ?? $report->jobOffer->employer->user->id)) }}" style="font-weight: 600; color: var(--text-dark); text-decoration: none;">
                                    {{ $report->jobOffer->employer->user->name ?? $report->user->name ?? '' }}
                                </a>
                            @else
                                <span style="color: var(--text-light);">Unknown User</span>
                            @endif
                        </td>
                        <td>
                            @if($report->idoffer)
                                <span class="badge" style="background-color: #e0f2fe; color: #0369a1; display:inline-block; padding: 2px 8px; border-radius: 4px; font-size: 0.8rem;">
                                    Job Offer
                                </span>
                                <div style="font-size: 0.9rem; margin-top: 4px;">
                                    <a href="{{ url('/admin/jobs/' . $report->idoffer) }}" style="color: var(--primary); text-decoration: none;">
                                        {{ $report->jobOffer->title ?? ('Job #' . $report->idoffer) }}
                                    </a>
                                </div>
                            @else
                                <span class="badge" style="background-color: #f3e8ff; color: #7e22ce; display:inline-block; padding: 2px 8px; border-radius: 4px; font-size: 0.8rem;">
                                    Profile
                                </span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ url('/admin/reports/' . $report->idreport) }}"
                                style="color: var(--text-dark); font-weight: 600; font-size: 1.1em ;text-decoration: none; border-bottom: 1px solid transparent; transition: border-color 0.2s;"
                                onmouseover="this.style.borderColor='var(--primary)'"
                                onmouseout="this.style.borderColor='transparent'">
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
                            <span class="badge pending">Pending</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center;">No reports found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection