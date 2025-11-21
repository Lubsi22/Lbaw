@extends('layouts.app')

@section('content')

<h2>Choose Your Role</h2>
<p>Please select the account type you wish to create.</p>

<form method="GET" action="{{ route('register.form') }}">
  @csrf

  <div class="role-selection">
    <input type="radio" id="role-seeker" name="role" value="seeker"
      {{ old('role', 'seeker') == 'seeker' ? 'checked' : '' }}>
    <label for="role-seeker">Job Seeker</label>

    <input type="radio" id="role-employer" name="role" value="employer"
      {{ old('role') == 'employer' ? 'checked' : '' }}>
    <label for="role-employer">Employer</label>
    @error('role')
    <span class="error" role="alert">{{ $message }}</span>
    @enderror
  </div>

  <a class="button button-outline" href="{{ route('login') }}">Back</a>
  <button type="submit">Next</button>
</form>

@endsection