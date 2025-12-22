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
                @if(request('sort'))
                <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif
            </form>
        </div>
    </div>
    <div class="faceted-search-container">
        {{-- Filter Sidebar --}}
        <aside class="filter-sidebar">
            <form action="{{ route('pages.cards') }}" method="GET">

                <div class="mb-3">
                    <h5>Category</h5>
                    @foreach ($categories as $category)
                    <div class="form-check checkbox-wrapper-21">
                        <label class="control control--checkbox">
                            {{ $category }}
                            <input type="checkbox" name="category[]" value="{{ $category }}" id="cat_{{ $loop->index }}" {{ in_array($category, request('category', [])) ? 'checked' : '' }}>
                            <span class="control__indicator"></span>
                        </label>
                    </div>
                    @endforeach
                </div>

                <div class="mb-3">
                    <h5>Schedule</h5>
                    @foreach ($types as $type)
                    <div class="form-check checkbox-wrapper-21">
                        <label class="control control--checkbox">
                            {{ $type }}
                            <input type="checkbox" name="type[]" value="{{ $type }}" id="type_{{ $loop->index }}" {{ in_array($type, request('type', [])) ? 'checked' : '' }}>
                            <span class="control__indicator"></span>
                        </label>
                    </div>
                    @endforeach
                </div>

                <div class="mb-3">
                    <h5>Location</h5>
                    @foreach ($locations as $location)
                    <div class="form-check checkbox-wrapper-21">
                        <label class="control control--checkbox">
                            {{ $location }}
                            <input type="checkbox" name="location[]" value="{{ $location }}" id="loc_{{ $loop->index }}" {{ in_array($location, request('location', [])) ? 'checked' : '' }}>
                            <span class="control__indicator"></span>
                        </label>
                    </div>
                    @endforeach
                </div>

                <div class="mb-3">
                    <h5>Salary Range</h5>
                    <div class="salary-inputs">
                        <div class="form-group">
                            <input type="number" class="form-control" id="min_salary" name="min_salary" value="{{ request('min_salary') }}" placeholder="Min Salary">
                        </div>

                        <div class="form-group">
                            <input type="number" class="form-control" id="max_salary" name="max_salary" value="{{ request('max_salary') }}" placeholder="Max Salary">
                        </div>
                    </div>
                </div>

                <div class="ordering-of-results mb-3">
                    <h5>Order by</h5>

                    @php
                        $sortOptions = [
                            'date_desc'   => 'Newest',
                            'date_asc'    => 'Oldest',
                            'end_asc'     => 'Expiring Soon',
                            'end_desc'    => 'Expiring Latest',
                            'salary_desc' => 'Highest Salary',
                            'salary_asc'  => 'Lowest Salary',
                        ];
                    @endphp

                    @foreach($sortOptions as $value => $label)
                        <div class="form-check checkbox-wrapper-21">
                            <label class="control control--checkbox">
                                {{ $label }}
                                
                                <input type="radio" 
                                    name="sort" 
                                    value="{{ $value }}" 
                                    id="sort_{{ $loop->index }}"
                                    {{ request('sort') === $value ? 'checked' : '' }}
                                    onclick="onlyOne(this)">
                                
                                <span class="control__indicator"></span>
                            </label>
                        </div>
                    @endforeach
                </div>
                <button type="submit" class="btn btn-primary">Apply Filters</button>
            </form>
        </aside>

        {{-- Job Offers Grid --}}
        <main class="job-offers-grid">
            @forelse ($cards as $card)
            @include('partials.card', ['job' => $card, 'card_class' => 'card-item'])
            @empty
            <p class="no-jobs">No jobs to present.</p>
            @endforelse

            {{-- Pagination --}}
            <div class="pagination-container">
                {{ $cards->withQueryString()->links() }}
            </div>
        </main>
    </div>
</div>

@endsection