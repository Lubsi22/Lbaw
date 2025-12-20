@props(['name' => 'languages', 'selected' => [], 'options' => []])

@php
    $id = 'lang_' . uniqid();
    if (is_string($selected)) {
        $selected = explode(',', trim($selected, '{}'));
    }
    $selected = old($name, $selected ?? []);
@endphp

<div class="form-group autocomplete-container langs-container-input" id="{{ $id }}_wrapper">
    <label class="label-title">Languages You Speak</label>
    
    <div id="{{ $id }}_tags" class="selected-tags">
        @foreach($selected as $lang)
            @if(!empty($lang))
                <span class="tag-badge">
                    {{ $lang }}
                    <input type="hidden" name="{{ $name }}[]" value="{{ $lang }}">
                    <span class="remove-tag" onclick="this.parentElement.remove()">&times;</span>
                </span>
            @endif
        @endforeach
    </div>
    <div class="input-bar" onclick="document.getElementById('{{ $id }}_input').focus" style="margin-top: 6px;">
        <input type="text" id="{{ $id }}_input" class="form-control language-input" placeholder="Type a language..." autocomplete="off">
    </div>
    
    <ul id="{{ $id }}_results" class="suggestions-list"></ul>
</div>

@once
    <style>
        .selected-tags { display: flex; flex-wrap: wrap; gap: 6px; }
        .tags-input-wrapper { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; padding: 0.4rem 0.75rem; border: 1px solid #dce0e8; border-radius: 0.5rem; background: white; min-height: 46px; cursor: text; }
        .tag-inner-input { border: none !important; outline: none !important; flex: 1; min-width: 120px; background: transparent; }
        .tag-badge { background: #f3f4f6; border: 1px solid #dce0e8; padding: 2px 8px; border-radius: 4px; display: flex; align-items: center; gap: 5px; font-size: 14px; width: fit-content;}
        .remove-tag { cursor: pointer; color: #9ca3af; font-weight: bold; }
        .suggestions-list { position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #dce0e8; z-index: 1000; display: none; max-height: 200px; overflow-y: auto; }
        .suggestions-list li { padding: 10px; cursor: pointer; border-bottom: 1px solid #f3f4f6; }
        .suggestions-list li:hover { background-color: #f9fafb; }
    </style>
    <script src="{{ asset('js/lang-autocomplete.js') }}"></script>
@endonce

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const languagesData = @json($options);
        
        initLanguageAutocomplete(
            '{{ $id }}_input', 
            '{{ $id }}_results', 
            '{{ $id }}_tags',
            '{{ $name }}',
            languagesData
        );
    });
</script>