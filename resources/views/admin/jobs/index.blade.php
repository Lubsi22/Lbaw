@extends('layouts.admin')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/faceted-search.css') }}">
@endpush

@section('title', 'Job Postings')

@section('content')

<header>
    <h1>Job Postings</h1>
</header>
<div class="admin-faceted-search-container">
    <div class="search-sidebar">
        <form id="faceted-search-form" action="{{ url('/admin/jobs') }}" method="GET">
            
            <div class="filter-group">
                <label for="status-filter">All</label>
                <select id="status-filter" name="jobofferstatus" class="filter-select" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="active" {{ request('jobofferstatus') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="pending" {{ request('jobofferstatus') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="rejected" {{ request('jobofferstatus') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="closed" {{ request('jobofferstatus') == 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="user-id-input">User ID</label>
                <input type="text" id="user-id-input" name="user_id" placeholder="User ID" class="search-input" value="{{ request('user_id') }}">
            </div>

            <div class="filter-group">
                <label for="date-input">End Date</label>
                <input type="date" id="date-input" name="enddate" class="search-input" value="{{ request('timestamp') }}">
            </div>

            <div style="grid-column: 1 / -1; display: flex; gap: 15px; align-items: flex-end;">
                
                <div class="filter-group" style="flex-grow: 1; margin-bottom: 0;">
                    <label for="search-input">Search</label>
                    <input type="text" id="search-input" name="search" placeholder="Search Job Offers by Title or ID..." class="search-input" value="{{ request('search') }}">
                </div>

                <button type="submit" class="apply-filters-btn" style="width: auto; min-width: 120px;">Search</button>
                <a href="{{ url('/admin/jobs') }}" class="btn btn-outline" style="text-decoration: none; line-height: 2.4;">Clear</a>
            </div>

        </form>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Posted By</th>
                    <th>Expiration Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jobs as $job)
                <tr>
                    <td>#{{ $job->idoffer }}</td>
                    <td>{{ $job->title }}</td>
                    <td>{{ $job->userEmployer->name ?? $job->employer->user->name ?? '' }}</td>
                    <td>
                        <div style="font-weight: 500;">
                            {{ \Carbon\Carbon::parse($job->enddate)->format('d M Y') }}
                        </div>
                    </td>
                    <td>
                        @php
                            $statusLabel = $job->jobofferstatus;

                            if ($job->jobofferstatus === 'Approved') {
                                $statusLabel = 'Active';
                                $badgeClass = 'active'; 
                            } elseif ($job->jobofferstatus === 'Pending') {
                                $badgeClass = 'pending'; 
                            } elseif ($job->jobofferstatus === 'Rejected') {
                                $badgeClass = 'rejected';
                            } elseif ($job->jobofferstatus === 'Closed') {
                                $badgeClass = 'closed';
                            }
                        @endphp
                        <span class="badge {{ $badgeClass }}">
                            {{ $statusLabel }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ url('/admin/jobs/' . $job->idoffer) }}" class="btn btn-outline">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 30px; font-weight: bold; color: #777;">
                        No job postings found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
