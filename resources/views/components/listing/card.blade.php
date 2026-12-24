@props(['listing'])

@php
$image = collect($listing->media)->first();
$benefit = $listing->offerDetails?->benefitLabel();
$opportunityType = $listing->opportunityDetails?->opportunity_type?->label();
$validity = $listing->deadline ?? $listing->end_date ?? $listing->event_date?->toDateString();
@endphp

<a href="{{ $listing->publicPath() }}" class="card listing-card" style="text-decoration:none">
    <div class="listing-card__media">
        @if ($image)
            <img src="{{ asset('storage/'.$image) }}" alt="{{ $listing->title }}" loading="lazy">
        @else
            <div class="listing-card__placeholder">{{ strtoupper(substr($listing->business->name, 0, 2)) }}</div>
        @endif
    </div>
    <div class="listing-card__body">
        <div class="listing-card__badges">
            <x-ui.badge variant="cobalt">{{ $listing->type->label() }}</x-ui.badge>
            @if ($opportunityType)<x-ui.badge variant="neutral">{{ $opportunityType }}</x-ui.badge>@endif
            @if ($benefit)<x-ui.badge variant="lime">{{ $benefit }}</x-ui.badge>@endif
            @if ($listing->opportunityDetails?->application_method === \App\Enums\ApplicationMethod::Plexha)<x-ui.badge variant="success">Apply in Plexha</x-ui.badge>@endif
            @if ($listing->featured_at)<x-ui.badge variant="lime">Featured</x-ui.badge>@endif
        </div>
        <h3 class="listing-card__title">{{ $listing->title }}</h3>
        <p class="small muted">{{ $listing->business->name }} · {{ $listing->category->name }}</p>
        @if ($validity)
            <p class="small muted">{{ $listing->type->value === 'event' ? 'Event date' : 'Valid until / deadline' }}: {{ \Illuminate\Support\Carbon::parse($validity)->format('d M Y') }}</p>
        @endif
        <div class="listing-card__meta">
            <span class="small" style="color:var(--cobalt);font-weight:600">View details →</span>
            <span class="small muted">{{ $listing->location ?: ($listing->is_remote ? 'Remote' : $listing->business->location_text) }}</span>
        </div>
    </div>
</a>
