@props(['variant' => 'cobalt'])

<span {{ $attributes->merge(['class' => 'badge badge--'.$variant]) }}>{{ $slot }}</span>
