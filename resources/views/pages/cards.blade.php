@extends('layouts.app')

@section('content')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/Cards-Grid.css') }}">
@endpush

<div class="homepage">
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