@php
    $secContent = !empty($globalSection?->content) ? $globalSection->content : (!empty($globalSection?->effective_content) ? $globalSection->effective_content : []);
@endphp
@include('partials.buy_rent_showcase_section', ['buyRentBlock' => $secContent])
