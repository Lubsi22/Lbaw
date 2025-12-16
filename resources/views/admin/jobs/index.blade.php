@extends('layouts.admin')

@section('title', 'Job Postings')

@section('content')

@php
    $activeTab = 'inline-flex items-center h-20 px-12 text-2xl font-bold text-center text-gray-550 border border-b-0 border-gray-300 rounded-t-lg bg-white whitespace-nowrap focus:outline-none';
    $inactiveTab = 'inline-flex items-center h-20 px-12 text-2xl font-bold text-center text-gray-400 bg-transparent border-b border-gray-300 whitespace-nowrap cursor-pointer hover:text-gray-550 hover:bg-gray-50 focus:outline-none';
@endphp

<header>
    <h1>Job Postings</h1>
</header>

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
                <td>#{{ $job->idoffer ?? $job->idOffer ?? $job->idOffer ?? '' }}</td>
                <td>{{ $job->title }}</td>
                <td>{{ $job->employer->user->name ?? $job->company_name ?? $job->name ?? $job->poster_name ?? '' }}</td>
                <td>
                    @php
                    $end = $job->endDate ?? $job->enddate ?? null;
                    @endphp
                    {{ $end ? \Carbon\Carbon::parse($end)->toDateString() : '' }}
                </td>
                <td>
                    @php
                        $statusLabel = $job->jobofferstatus;

                        if ($job->jobofferstatus === 'Approved') {
                            $statusLabel = 'Active';
                            $badgeClass = 'active'; 
                        } elseif ($job->jobofferstatus === 'Pending') {
                            $badgeClass = 'Pending'; 
                        } elseif ($job->jobofferstatus === 'Rejected') {
                            $badgeClass = 'Rejected';
                        } elseif ($job->jobofferstatus === 'Closed') {
                            $badgeClass = 'Closed';
                        }
                    @endphp
                    <span class="badge {{ $badgeClass }}">
                        {{ $statusLabel }}
                    </span>
                </td>
                <td>
                    <a href="{{ url('/admin/jobs/' . ($job->idoffer ?? $job->idOffer ?? '')) }}" class="btn btn-outline">View</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 30px; font-weight: bold; color: #777;">
                    No job postings found in this category.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

<script src="https://cdn.tailwindcss.com"></script>