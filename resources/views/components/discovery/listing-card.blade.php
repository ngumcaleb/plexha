@props(['listing'])

@php
    $image = collect($listing->media)->first();
    $business = $listing->business;
    $benefit = $listing->offerDetails?->benefitLabel();
    $opportunityType = $listing->opportunityDetails?->opportunity_type?->label();
    $location = $listing->location ?: ($listing->is_remote ? 'Remote' : ($business->location_text ?: 'Buea'));
    $surface = match ($listing->type->value) {
        'offer' => 'offer',
        'event' => 'event',
        default => 'opportunity',
    };
@endphp

<a href="{{ $listing->publicPath() }}" class="plexha-listing-card">
    <div class="plexha-listing-card__media">
        @if ($image)
            <img src="{{ asset('storage/'.$image) }}" alt="{{ $listing->title }}" loading="lazy">
        @else
            <div class="plexha-listing-card__placeholder plexha-listing-card__placeholder--{{ $surface }}">
                <span class="plexha-listing-card__placeholder-mark">{{ strtoupper(substr($business->name, 0, 1)) }}</span>
                <span class="plexha-listing-card__placeholder-name">{{ $business->name }}</span>
            </div>
        @endif
        <span class="plexha-listing-card__category">{{ $listing->category->name }}</span>
        @if ($benefit)
            <span class="plexha-listing-card__benefit">{{ $benefit }}</span>
        @endif
    </div>
    <div class="plexha-listing-card__body">
        <div class="plexha-listing-card__eyebrow">
            <span>{{ $listing->type->label() }}</span>
            @if ($opportunityType)<span>{{ $opportunityType }}</span>@endif
        </div>
        <h3>{{ $listing->title }}</h3>
        <div class="plexha-listing-card__business">
            @if ($business->logo_path)
                <img src="{{ asset('storage/'.$business->logo_path) }}" alt="" loading="lazy">
            @else
                <span>{{ strtoupper(substr($business->name, 0, 1)) }}</span>
            @endif
            <span>{{ $business->name }}</span>
            <span class="plexha-listing-card__separator" aria-hidden="true">·</span>
            <span class="plexha-listing-card__location">{{ $location }}</span>
        </div>
        @if ($listing->opportunityDetails?->application_method === \App\Enums\ApplicationMethod::Plexha)
            <span class="plexha-listing-card__apply">Apply in Plexha</span>
        @endif
    </div>
</a>
