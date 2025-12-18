@extends('layouts.admin')

@section('content')
<h1>Edit User: {{ $user->username }}</h1>

<form action="{{ route('users.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="field-group">
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control">
    </div>

    <div class="field-group">
        <label>Username</label>
        <input type="text" name="username" value="{{ old('username', $user->username) }}" class="form-control">
    </div>

    <div class="field-group">
        <label>New Password (leave blank to keep current)</label>
        <input type="password" name="password" class="form-control">
    </div>

    <div class="field-group">
        <label>Confirm New Password</label>
        <input type="password" name="password_confirmation" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Update User</button>
    <a href="{{ route('users.show', $user->id) }}" class="btn btn-secondary">Cancel</a>
</form>

@endsection