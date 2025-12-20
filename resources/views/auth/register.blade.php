@extends('layouts.app')

@section('content')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/Register.css') }}">
<style>
  .help-icon {
    cursor: pointer;
    color: #007bff;
    font-weight: bold;
    margin-left: 5px;
  }

  .help-text {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    padding: 8px;
    margin-top: 5px;
    font-size: 0.9em;
    color: #495057;
    display: none;
  }
</style>
@endpush

<div class="registerPage" id="registration">
  <h2>Register as a {{ $role === 'seeker' ? 'Job Seeker' : 'Employer' }}</h2>

  <form method="POST" action="{{ route('register') }}">
    @csrf

    <input type="hidden" name="role" value="{{ $role }}">

    @if ($role === 'seeker')
    <label for="name">Name</label>
    <input
      id="name"
      type="text"
      name="name"
      value="{{ old('name') }}"
      placeholder="Enter your full name"
      required
      autocomplete="name">
    @error('name')
    <span id="name-error" class="error" role="alert">{{ $message }}</span>
    @enderror
    @endif

    @if ($role === 'employer')
    <label for="company_name">Company Name</label>
    <input
      id="company_name"
      type="text"
      name="company_name"
      value="{{ old('company_name') }}"
      placeholder="Enter your company name"
      required
      autocomplete="organization">
    @error('company_name')
    <span class="error" role="alert">{{ $message }}</span>
    @enderror
    @endif


    <label for="username">Username</label>
    <input
      id="username"
      type="text"
      name="username"
      value="{{ old('username') }}"
      placeholder="Choose a username"
      required
      autocomplete="username">
    @error('username')
    <span id="username-error" class="error" role="alert">{{ $message }}</span>
    @enderror

    @if ($role === 'seeker')
    <label for="birthdate">Date of Birth <span class="help-icon" onclick="toggleHelp('birthdate-help')">?</span></label>
    <input
      id="birthdate"
      class="form-control @error('birthdate') is-invalid @enderror"
      type="text"
      name="birthdate"
      value="{{ old('birthdate') }}"
      placeholder="YYYY-MM-DD"
      required
      autocomplete="birthdate">
    @error('birthdate')
    <span id="invalid-birthdate" class="error" role="alert">{{ $message }}</span>
    @enderror
    <div id="birthdate-help" class="help-text">Enter your date of birth in YYYY-MM-DD format (e.g., 1990-05-15).</div>
    @endif


    <label for="email">E-Mail Address</label>
    <input
      id="email"
      type="email"
      name="email"
      value="{{ old('email') }}"
      placeholder="Enter your email address"
      required
      autocomplete="email"
      inputmode="email">
    @error('email')
    <span id="email-error" class="error" role="alert">{{ $message }}</span>
    @enderror

    <label for="phoneNumber">Phone Number <span class="help-icon" onclick="toggleHelp('phone-help')">?</span></label>
    <input
      id="phoneNumber"
      type="phoneNumber"
      name="phoneNumber"
      value="{{ old('phoneNumber') }}"
      placeholder="Enter your phone number"
      required
      autocomplete="phoneNumber"
      inputmode="phoneNumber">
    @error('phoneNumber')
    <span id="phoneNumber-error" class="error" role="alert">{{ $message }}</span>
    @enderror
    <div id="phone-help" class="help-text">Enter a valid phone number, including country code if international (e.g., +351 912345678).</div>

    <div style="margin-bottom: 5px;">
      <x-location-input name="location" required="true" />

      <div style="margin-top: 5px;">
        <span class="help-icon" onclick="toggleHelp('location-help')" style="font-size: 1rem;">
          Is your location hard to find? <span style="text-decoration: underline;">Click for help</span>
        </span>
      </div>
    </div>
    @error('location')
    <span id="location-error" class="error" role="alert">{{ $message }}</span>
    @enderror
    <div id="location-help" class="help-text">Enter your city or region (e.g., Lisbon, Portugal).</div>

    <label for="password">Password <span class="help-icon" onclick="toggleHelp('password-help')">?</span></label>
    <input
      id="password"
      type="password"
      name="password"
      placeholder="Enter a password"
      required
      autocomplete="new-password">
    @error('password')
    <span id="password-error" class="error" role="alert">{{ $message }}</span>
    @enderror
    <div id="password-help" class="help-text">Password must be at least 8 characters long and include uppercase, lowercase, number, and special character.</div>

    <label for="password-confirm">Confirm Password</label>
    <input
      id="password-confirm"
      type="password"
      name="password_confirmation"
      placeholder="Confirm your password"
      required
      autocomplete="new-password">

    <div class="form-actions">
      <a class="button button--outline" href="{{ route('login') }}">Leave</a>
      <a class="button button--outline" href="{{ route('register') }}">Change Role</a>
      <button class="button" type="submit">Register</button>
    </div>
  </form>


  @endsection

  @push('scripts')
  <script>
    function toggleHelp(id) {
      var el = document.getElementById(id);
      el.style.display = el.style.display === 'none' ? 'block' : 'none';
    }
  </script>
  @endpush
</div>