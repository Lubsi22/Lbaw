@extends('layouts.app')

@section('content')
<div class="container">
    <h1>My Applications</h1>
    <a href="{{ route('jobseeker.applications.hidden') }}" class="btn btn-secondary mb-3">View Hidden Applications</a>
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
                    @if($application->status === 'Sent')
                    <form action="{{ route('applications.destroy', $application->idapplication) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Withdraw</button>
                    </form>
                    @elseif($application->status === 'Rejected')
                    <form action="{{ route('jobseeker.applications.hide', $application->idapplication) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-secondary">Hide</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection