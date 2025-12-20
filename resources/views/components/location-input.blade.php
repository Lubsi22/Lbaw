@props(['name' => 'location', 'value' => '', 'required' => false])

@php
    $id = 'loc_' . uniqid();
@endphp

<div class="form-group autocomplete-container">
    <label for="{{ $id }}_input" class="form-label">Location</label>
    
    <input 
        type="text" 
        name="{{ $name }}" 
        id="{{ $id }}_input" 
        class="form-control location-input" 
        placeholder="Type a city..." 
        value="{{ old($name, $value) }}"
        autocomplete="off"
        {{ $required ? 'required' : '' }}
    >
    
    <ul id="{{ $id }}_results" class="suggestions-list"></ul>

    <input type="hidden" name="latitude" id="{{ $id }}_lat">
    <input type="hidden" name="longitude" id="{{ $id }}_lng">
</div>

@once
    <script src="{{ asset('js/osm-autocomplete.js') }}"></script>
    <style>
        .autocomplete-container { position: relative; width: 100%; }
        .suggestions-list { position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ddd; z-index: 1000; list-style: none; margin: 0; padding: 0; display: none; }
        .suggestions-list li { padding: 10px; cursor: pointer; border-bottom: 1px solid #eee; }
        .suggestions-list li:hover { background-color: #f0f0f0; }
    </style>
@endonce

<script>
    document.addEventListener('DOMContentLoaded', function() {
        initLocationAutocomplete(
            '{{ $id }}_input', 
            '{{ $id }}_results', 
            '{{ $id }}_lat', 
            '{{ $id }}_lng'
        );
    });
</script>