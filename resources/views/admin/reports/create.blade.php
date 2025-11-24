@extends('layouts.admin')

@section('title', 'Create Report')

@section('content')
<header>
    <h1>Create Report</h1>
</header>

<div class="form-container">
    <form action="{{ url('/admin/reports') }}" method="POST">
        @csrf

        <input type="hidden" name="id" value="{{ $id ?? '' }}">
        <input type="hidden" name="idOffer" value="{{ $idOffer ?? '' }}">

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