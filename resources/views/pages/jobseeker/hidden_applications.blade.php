@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Hidden Applications</h1>
    <table class="table">
        <thead>
            <tr>
                <th>Job Title</th>
                <th>Company</th>
                <th>Status</th>
                <th>Applied At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($applications as $application)
            <tr>
                <td>{{ $application->jobOffer->title }}</td>
                <td>{{ $application->jobOffer->employer->user->name }}</td>
                <td>{{ $application->status }}</td>
                <td>{{ $application->timestamp ? $application->timestamp->format('Y-m-d') : 'N/A' }}</td>
                <td>
                    <form action="{{ route('jobseeker.applications.unhide', $application->idapplication) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success">Unhide</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
