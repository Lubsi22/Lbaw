@extends('layouts.app')

@section('content')
<div class="container">
    <div class="faceted-search-container">
        <aside class="filter-sidebar">
            <form action="{{ route('pages.cards.search') }}" method="GET">

                {{-- Text Search Input --}}
                <div class="mb-4">
                    <label class="form-label fw-bold">Search</label>
                    <input type="text" name="query" class="form-control" placeholder="Keywords..." value="{{ request('query') }}">
                </div>

                <h4 class="mb-3">Filters</h4>

                <div class="mb-4">
                    <h5 class="fw-bold">Category</h5>
                    @foreach ($categories as $category)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="category[]" value="{{ $category }}" id="cat_{{ $loop->index }}" {{ in_array($category, request('category', [])) ? 'checked' : '' }}>
                        <label class="form-check-label" for="cat_{{ $loop->index }}">
                            {{ $category }}
                        </label>
                    </div>
                    @endforeach
                </div>

                <div class="mb-4">
                    <h5 class="fw-bold">Type</h5>
                    @foreach ($types as $type)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="type[]" value="{{ $type }}" id="type_{{ $loop->index }}" {{ in_array($type, request('type', [])) ? 'checked' : '' }}>
                        <label class="form-check-label" for="type_{{ $loop->index }}">
                            {{ $type }}
                        </label>
                    </div>
                    @endforeach
                </div>

                <div class="mb-4">
                    <h5 class="fw-bold">Location</h5>
                    @foreach ($locations as $location)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="location[]" value="{{ $location }}" id="loc_{{ $loop->index }}" {{ in_array($location, request('location', [])) ? 'checked' : '' }}>
                        <label class="form-check-label" for="loc_{{ $loop->index }}">
                            {{ $location }}
                        </label>
                    </div>
                    @endforeach
                </div>

                <div class="mb-4">
                    <h5 class="fw-bold">Salary Range</h5>
                    <div class="d-flex gap-2">
                        <input type="number" class="form-control mb-1" id="min_salary" name="min_salary" value="{{ request('min_salary') }}" placeholder="Min Salary">
                        <input type="number" class="form-control" id="max_salary" name="max_salary" value="{{ request('max_salary') }}" placeholder="Max Salary">
                    </div>
                </div>

                <div class="mb-4">
                    <button type="submit" class="btn btn-primary d-block mx-auto" id="apply-filters-btn">
                        Apply Filters
                    </button>
                </div>
            </form>
        </aside>

        <div class="job-offers-grid">
            <div class="row">
                @forelse ($cards as $card)
                <div class="col-md-6 mb-4">
                    @include('partials.card', ['card' => $card])
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-light text-center">
                        No job offers found matching your criteria.
                    </div>
                </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $cards->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection