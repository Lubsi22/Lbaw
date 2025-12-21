@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/RoleSelection.css') }}">
@endpush

@section('content')
<div class="roleSelectionPage" id="rs-page">
  <div class="role-selection-card">
  <h2>Choose Your Role</h2>
  <p>Please select the account type you wish to create</p>


    <form method="GET" action="{{ route('register.form') }}">
      @csrf

      <div class="role-selection">

        {{-- Job Seeker Radio Group --}}
        <input type="radio" id="role-seeker" name="role" value="seeker"
          {{ $currentRole === 'seeker' ? 'checked' : '' }}>
        <label for="role-seeker">
          Job Seeker
        </label>

        {{-- Employer Radio Group --}}
        <input type="radio" id="role-employer" name="role" value="employer"
          {{ $currentRole === 'employer' ? 'checked' : '' }}>
        <label for="role-employer">
          Employer
        </label>

        @error('role')
        <span class="error" role="alert">{{ $message }}</span>
        @enderror
      </div>

      <div class="form-navigation" id="rs-options">
        <a class="button button--outline" href="{{ route('login') }}">Go Back</a>
        <button class="button" type="submit">Next</button>
      </div>
    </form>
  </div>
</div>
@endsection