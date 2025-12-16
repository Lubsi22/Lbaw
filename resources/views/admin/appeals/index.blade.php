@extends('layouts.admin')

@section('content')
<header>
    <h1>Appeal Unblock Requests</h1>
</header>

<div class="table-container">
    <table>
    <tr>
        <th>Email</th>
        <th>Status</th>
        <th>Date</th>
        <th></th>
    </tr>
    @foreach($appeals as $appeal)
    <tr>
        <td>{{ $appeal->email }}</td>
        <td>
            {{ ucfirst($appeal->status) }}
        </td>
        <td>{{ $appeal->created_at }}</td>
        <td>
            <a href="{{ route('admin.appeals.show', $appeal->idAppeal) }}"class="btn btn-outline">View</a>
        </td>
    </tr>
    @endforeach
</table>
</div>
@endsection