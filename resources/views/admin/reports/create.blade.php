@extends('layouts.admin')

@section('title', 'Create Report')

@section('content')
<header>
    <h1>Create Report</h1>
</header>

<div class="form-container">
    <form action="{{ route('reports.store') }}" method="POST">
        @csrf

        <input type="hidden" name="idOffer" value="{{ $idOffer ?? $job->idoffer ?? $idoffer ?? '' }}">
        <input type="hidden" name="id" value="{{ $user->id ?? '' }}">

        <div class="field-group">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" required>
        </div>

        <div class="field-group">
            <label for="comment">Details</label>
            <textarea id="comment" name="comment" rows="6" required></textarea>
        </div>

        <div class="field-group">
            <label for="notifyUser">Also send notification to user</label>
            <select id="notifyUser" name="notifyUser">
                <option value="1" selected>Yes</option>
                <option value="0">No</option>
            </select>
        </div>

        <div style="margin-top:1rem;">
            <button class="btn" type="submit">Submit Report</button>
            <a class="btn" href="{{ url('/admin/reports') }}">Cancel</a>
        </div>
    </form>
</div>

@endsection