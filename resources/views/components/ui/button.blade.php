@props(['href' => null, 'variant' => 'primary', 'size' => 'md', 'type' => 'button', 'block' => false])

@php
$classes = 'btn btn--'.$variant.($size === 'sm' ? ' btn--sm' : '').($block ? ' btn--block' : '');
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
