@props(['title', 'description' => null, 'href' => null, 'label' => 'Get started', 'icon' => '✦'])

<div class="empty">
    <div class="empty__icon">{{ $icon }}</div>
    <h3>{{ $title }}</h3>
    @if ($description)<p>{{ $description }}</p>@else<p></p>@endif
    @if ($href)
        <x-ui.button :href="$href">{{ $label }}</x-ui.button>
    @endif
</div>
