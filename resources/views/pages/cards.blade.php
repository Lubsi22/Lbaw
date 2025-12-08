@extends('layouts.app')

@section('content')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/Cards-Grid.css') }}">
<link rel="stylesheet" href="{{ asset('css/faceted-search.css') }}">
@endpush

<div class="container">
    {{-- Search bar at the top --}}
    <div class="search-section-cards mt-4">
        <div class="search-bar">
            <form action="{{ route('pages.cards') }}" method="GET" class="search-form">
                <input type="text" name="query" placeholder="Search for jobs..." class="search-input" value="{{ request('query') }}">
                <button type="submit" class="search-button">Search</button>
            </form>
        </div>
    </div>

    <div class="faceted-search-container">
        {{-- Filter Sidebar --}}
        <aside class="filter-sidebar">
            <form action="{{ route('pages.cards') }}" method="GET">
                <h4>Filters</h4>
                <hr>

                <div class="mb-3">
                    <h5>Category</h5>
                    @foreach ($categories as $category)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="category[]" value="{{ $category }}" id="cat_{{ $loop->index }}" {{ in_array($category, request('category', [])) ? 'checked' : '' }}>
                        <label class="form-check-label" for="cat_{{ $loop->index }}">{{ $category }}</label>
                    </div>
                    @endforeach
                </div>

                <div class="mb-3">
                    <h5>Type</h5>
                    @foreach ($types as $type)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="type[]" value="{{ $type }}" id="type_{{ $loop->index }}" {{ in_array($type, request('type', [])) ? 'checked' : '' }}>
                        <label class="form-check-label" for="type_{{ $loop->index }}">{{ $type }}</label>
                    </div>
                    @endforeach
                </div>

                <div class="mb-3">
                    <h5>Location</h5>
                    @foreach ($locations as $location)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="location[]" value="{{ $location }}" id="loc_{{ $loop->index }}" {{ in_array($location, request('location', [])) ? 'checked' : '' }}>
                        <label class="form-check-label" for="loc_{{ $loop->index }}">{{ $location }}</label>
                    </div>
                    @endforeach
                </div>

                <div class="mb-3">
                    <h5>Salary Range</h5>
                    <div class="form-group">
                        <input type="number" class="form-control" id="min_salary" name="min_salary" value="{{ request('min_salary') }}" placeholder="Min Salary">
                    </div>
                    <div class="form-group">
                        <input type="number" class="form-control" id="max_salary" name="max_salary" value="{{ request('max_salary') }}" placeholder="Max Salary">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Apply Filters</button>
            </form>
        </aside>

        {{-- Job Offers Grid --}}
        <main class="job-offers-grid">
            <div class="row">
                @forelse ($cards as $card)
                <div class="col-md-6 mb-4">
                    @include('partials.card', ['job' => $card])
                </div>
                @empty
                <div class="col">
                    <p class="no-jobs">No jobs to present.</p>
                </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-center mt-4">
                {{ $cards->withQueryString()->links() }}
            </div>
        </main>
    </div>
</div>

@endsection