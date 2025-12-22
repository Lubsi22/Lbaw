@extends('layouts.admin')

@section('title', 'Manage Users')

@section('content')
<header>
    <h1>User Management</h1>
</header>

<div class="admin-faceted-search-container">
    <div class="search-sidebar">
        <form id="faceted-search-form" action="{{ url('/admin/users') }}" method="GET">
            
            <div class="filter-group">
                <label for="status-filter">Status</label>
                <select id="status-filter" name="userstatus" class="filter-select" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="active" {{ strtolower(request('userstatus')) == 'active' ? 'selected' : '' }}> Active </option>
                    <option value="blocked" {{ strtolower(request('userstatus')) == 'blocked' ? 'selected' : '' }}> Blocked </option>
                    <option value="deleted" {{ strtolower(request('userstatus')) == 'deleted' ? 'selected' : '' }}> Deleted </option>
            </select>
            </div>

            <div class="filter-group">
                <label for="type-filter">Type</label>
                <select id="type-filter" name="usertype" class="filter-select" onchange="this.form.submit()">
                    <option value="">All Types</option>
                    <option value="job_seeker" {{ request('usertype') == 'job_seeker' ? 'selected' : '' }}>Job Seeker</option>
                    <option value="employer" {{ request('usertype') == 'employer' ? 'selected' : '' }}>Employer</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="user-id-input">User ID</label>
                <input type="text" id="user-id-input" name="user_id" placeholder="User ID" class="search-input" value="{{ request('user_id') }}">
            </div>

            <div style="grid-column: 1 / -1; display: flex; gap: 15px; align-items: flex-end;">
                <div class="filter-group" style="flex-grow: 1; margin-bottom: 0;">
                    <label for="search-input">Search</label>
                    <input type="text" id="search-input" name="search" placeholder="Search Users by name, email..." class="search-input" value="{{ request('search') }}">
                </div>
                <button type="submit" class="apply-filters-btn" style="width: auto; min-width: 120px;">Search</button>
                <a href="{{ url('/admin/users') }}" class="btn btn-outline" style="text-decoration: none; line-height: 2.4;">Clear</a>
            </div>
        </form>
    </div>

    <div class="table-container" style="margin-top: 20px;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Role</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>#{{ $user->id }}</td>
                    <td>
                        <a href="{{ url('/admin/users/' . $user->id) }}" class="user-link" style="font-weight: 600; color: var(--primary); text-decoration: none;">
                            {{ $user->name }}
                        </a>
                    </td>
                    <td>
                        <span style="text-transform: capitalize;">{{ strtolower($user->usertype) }}</span>
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @php
                        $statusLabel = $user->userstatus;

                        if ($user->userstatus === 'Active') {
                            $badgeClass = 'active'; 
                        } elseif ($user->userstatus === 'Blocked') {
                            $badgeClass = 'blocked'; 
                        } elseif ($user->userstatus === 'Deleted') {
                            $badgeClass = 'closed';
                        }
                        @endphp
                        <span class="badge {{ $badgeClass }}">
                            {{ $statusLabel }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ url('/admin/users/' . $user->id) }}" class="btn btn-outline">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 40px; color: #666;">
                        <p>No users found.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection