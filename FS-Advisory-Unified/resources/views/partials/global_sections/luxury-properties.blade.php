@php
    $secContent = !empty($globalSection?->content) ? $globalSection->content : (!empty($globalSection?->effective_content) ? $globalSection->effective_content : []);
@endphp
@include('partials.luxury_properties_section', ['luxuryBlock' => $secContent])
