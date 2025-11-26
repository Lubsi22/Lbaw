@extends('layouts.app')

@section('content')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/Cards-Grid.css') }}">
@endpush

<div class="homepage">
    <div class="search-section-cards">
        <div class="search-bar">
            <form action="{{ route('pages.cards.search') }}" method="GET" class="search-form">
                <input type="text" name="query" placeholder="Search for jobs..." class="search-input" value="{{ request('query') }}">
                <button type="submit" class="search-button">Search</button>
            </form>
        </div>
    </div>

    <div class="container-principal">
        <section id="job-cards" class="cards-container">
            @each('partials.card', $cards, 'job')
            @if(count($cards) === 0)
                <p class="no-jobs">No jobs to present.</p>
            @endif
        </section>
    </div>
</div>

@endsection