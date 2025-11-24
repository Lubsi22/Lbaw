@extends('layouts.admin')

@section('title', 'Job Postings')

@section('content')
<header>
    <h1>Active Job Postings</h1>
</header>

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
            @foreach($jobs as $job)
            <tr>
                <td>#{{ $job->idoffer ?? $job->idOffer ?? $job->idOffer ?? '' }}</td>
                <td>{{ $job->title }}</td>
                <td>{{ $job->company_name ?? $job->name ?? $job->poster_name ?? '' }}</td>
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
            @endforeach
        </tbody>
    </table>
</div>
@endsection