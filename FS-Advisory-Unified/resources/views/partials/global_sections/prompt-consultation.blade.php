@php
    $secContent = !empty($globalSection?->content) ? $globalSection->content : (!empty($globalSection?->effective_content) ? $globalSection->effective_content : []);
@endphp
@include('partials.prompt_consultation_section', ['promptBlock' => $secContent])
