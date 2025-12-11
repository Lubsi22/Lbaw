@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Job Seeker Dashboard</h1>
    <p>Welcome, {{ $user->name }}!</p>
    <p>This is your dashboard. More features will be added soon.</p>
    <a href="{{ route('jobseeker.applications') }}" class="btn btn-primary">My Applications</a>
</div>
@endsection