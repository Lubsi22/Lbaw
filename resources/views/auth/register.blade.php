@extends('layouts.app')

@section('content')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/Register.css') }}">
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
    <label for="birthdate">Date of Birth</label>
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

    <label for="phoneNumber">Phone Number</label>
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

    <label for="location">Location</label>
    <input
      id="location"
      type="location"
      name="location"
      value="{{ old('location') }}"
      placeholder="Enter your location"
      required
      autocomplete="location"
      inputmode="location">
    @error('location')
    <span id="location-error" class="error" role="alert">{{ $message }}</span>
    @enderror

    <label for="password">Password</label>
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
</div>