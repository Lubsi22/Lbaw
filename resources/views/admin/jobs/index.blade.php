@extends('layouts.admin')

@section('title', 'Job Postings')

@section('content')
<header>
    <h1>Active Job Postings</h1>
</header>

<div class="search-section-cards mt-4" style="display: flex; justify-content: center; margin-bottom: 20px;">
    <form action="{{ url('/admin/jobs') }}" method="GET" class="search-form" style="display: flex; align-items: center;">
        <div class="search-bar" style="background-color: white; display: flex; border-radius: 5px;">
            <input type="text" name="search" placeholder="Search jobs..." class="search-input" value="{{ request('search') }}">
        </div>
        <button type="submit" class="search-button" style="margin-left: 10px;">Search</button>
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
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jobs as $job)
            <tr>
                <td>#{{ $job->idoffer }}</td>
                <td>{{ $job->title }}</td>
                <td>{{ $job->employer->user->name }}</td>
                <td>
                    {{ \Carbon\Carbon::parse($job->enddate)->toDateString() }}
                </td>
                <td>
                    <a href="{{ url('/admin/jobs/' . $job->idoffer) }}" class="btn btn-outline">View</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center;">No results found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection