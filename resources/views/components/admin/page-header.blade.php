@props(['title', 'subtitle' => null])

<div class="section-head" style="margin-bottom:24px">
    <div>
        <h1 style="font-size:26px">{{ $title }}</h1>
        @if ($subtitle)<p class="small muted" style="margin-top:6px">{{ $subtitle }}</p>@endif
    </div>
    <div class="row">{{ $slot }}</div>
</div>
