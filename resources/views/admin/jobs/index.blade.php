@extends('layouts.admin')

@section('title', 'Job Postings')

@section('content')

@php
    $activeTab = 'inline-flex items-center h-20 px-12 text-2xl font-bold text-center text-gray-900 border border-b-0 border-gray-300 rounded-t-lg bg-white whitespace-nowrap focus:outline-none';
    $inactiveTab = 'inline-flex items-center h-20 px-12 text-2xl font-bold text-center text-gray-400 bg-transparent border-b border-gray-300 whitespace-nowrap cursor-pointer hover:text-gray-600 hover:bg-gray-50 focus:outline-none';
@endphp

<div class="status-header flex overflow-x-auto whitespace-nowrap mb-0">
    <a href="?status=active" class="status-card {{ (request('status') == 'active' || !request('status')) ? $activeTab : $inactiveTab }}">
        Active Job Postings
    </a>

    <a href="?status=pending" class="status-card {{ request('status') == 'pending' ? $activeTab : $inactiveTab }}">
        Pending Job Postings
    </a>

    <a href="?status=rejected" class="status-card {{ request('status') == 'rejected' ? $activeTab : $inactiveTab }}">
        Rejected Job Postings
    </a>

    <a href="?status=closed" class="status-card {{ request('status') == 'closed' ? $activeTab : $inactiveTab }}">
        Closed Job Postings
    </a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Posted By</th>
                <th>Expiration Date</th>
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