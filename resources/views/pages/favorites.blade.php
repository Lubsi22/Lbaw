@extends('layouts.app') 

@section('content')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/Favorites.css') }}">
@endpush

<div class="favorites-container">
    <h1 class="title">My Favorites</h1>

    @if($jobOffers->isEmpty())
        <div class="no-jobs">
            <p>You don't have favorites yet. Go explore job offers!</p>
        </div>
    @else
        <div class="favorites-cards-grid"> 
            @foreach($jobOffers as $job)
                @include('partials.card', ['job' => $job])
            @endforeach
        </div>

        {{ $jobOffers->links() }}
    @endif
</div>

@push('scripts')
    <script src="{{ asset('js/favorites.js') }}"></script>
@endpush

@endsection