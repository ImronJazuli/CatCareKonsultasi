@props([
    'variant' => 'pink',
    'href' => null,
    'type' => 'button',
])

@php
    $variantClass = match ($variant) {
        'violet' => 'btn-sel--violet',
        'mint' => 'btn-sel--mint',
        'amber' => 'btn-sel--amber',
        'white' => 'btn-sel--white',
        default => 'btn-sel--pink',
    };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "btn-sel {$variantClass}"]) }}>
        <span class="sel-h sel-h--tl" aria-hidden="true"></span>
        <span class="sel-h sel-h--tr" aria-hidden="true"></span>
        <span class="sel-h sel-h--bl" aria-hidden="true"></span>
        <span class="sel-h sel-h--br" aria-hidden="true"></span>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "btn-sel {$variantClass}"]) }}>
        <span class="sel-h sel-h--tl" aria-hidden="true"></span>
        <span class="sel-h sel-h--tr" aria-hidden="true"></span>
        <span class="sel-h sel-h--bl" aria-hidden="true"></span>
        <span class="sel-h sel-h--br" aria-hidden="true"></span>
        {{ $slot }}
    </button>
@endif
