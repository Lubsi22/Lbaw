@extends('layouts.app')

@section('content')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/Favorites.css') }}">
<link rel="stylesheet" href="{{ asset('css/Cards-Grid.css') }}">

@endpush

<div class="favorites-container">
    <h1 class="title">My Favorites</h1>

    <div class="search-section-cards mt-4">
        <div class="search-bar">
            <form action="{{ route('job-offers.favorites') }}" method="GET" class="search-form">
                <input type="text" name="query" placeholder="Search favorites..." class="search-input" value="{{ request('query') }}">
                <button type="submit" class="search-button">Search</button>
            </form>
        </div>
    </div>
</div>

@if($favorites->isEmpty())
<div class="no-jobs">Nothing found. Go explore job offers!</p>
</div>
@else
<div class="favorites-cards-grid">
    @foreach($favorites as $job)
    @include('partials.card', ['job' => $job])
    @endforeach
</div>

{{ $favorites->links() }}
@endif
</div>

@push('scripts')
<script src="{{ asset('js/favorites.js') }}"></script>
@endpush

@endsection