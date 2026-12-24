@props(['pad' => true, 'flat' => false])

<div {{ $attributes->merge(['class' => 'card'.($pad ? ' card--pad' : '').($flat ? ' card--flat' : '')]) }}>
    {{ $slot }}
</div>
