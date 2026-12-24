@props(['listing', 'featured' => false])

@php
    $image = collect($listing->media)->first();
    $business = $listing->business;
    $benefit = $listing->offerDetails?->benefitLabel();
    $opportunityType = $listing->opportunityDetails?->opportunity_type?->label();
    $location = $listing->is_remote ? 'Remote' : ($listing->location ?: ($business->location_text ?: 'Buea'));
    $deadline = $listing->deadline ?? $listing->end_date ?? $listing->event_date;
    $icon = match ($listing->type->value) {
        'offer' => 'tag',
        'event' => 'calendar',
        default => 'briefcase',
    };
@endphp

<a href="{{ $listing->publicPath() }}" {{ $attributes->merge(['class' => 'pub-card'.($featured ? ' pub-card--featured' : '')]) }}>
    <div class="pub-card__media">
        @if ($image)
            <img src="{{ asset('storage/'.$image) }}" alt="{{ $listing->title }}" loading="lazy">
        @else
            <div class="pub-card__placeholder"><span>{{ strtoupper(substr($business->name, 0, 2)) }}</span></div>
        @endif
        <span class="pub-card__tag"><x-icon name="{{ $icon }}" :size="13" /> {{ $listing->category->name }}</span>
        @if ($benefit)<span class="pub-card__benefit">{{ $benefit }}</span>@endif
    </div>
    <div class="pub-card__body">
        <div class="pub-card__meta">
            <span>{{ $listing->type->label() }}</span>
            @if ($opportunityType)<span class="pub-card__dot" aria-hidden="true"></span><span>{{ $opportunityType }}</span>@endif
            @if ($featured)<span class="pub-card__dot" aria-hidden="true"></span><span class="pub-card__star">Featured</span>@endif
        </div>
        <h3 class="pub-card__title">{{ $listing->title }}</h3>
        <div class="pub-card__footer">
            <span class="pub-card__business">
                @if ($business->logo_path)
                    <img class="pub-card__avatar" src="{{ asset('storage/'.$business->logo_path) }}" alt="" loading="lazy">
                @else
                    <span class="pub-card__avatar">{{ strtoupper(substr($business->name, 0, 1)) }}</span>
                @endif
                <span>{{ $business->name }}</span>
            </span>
            @if ($deadline)
                <span class="pub-card__date"><x-icon name="clock" :size="13" /> {{ $deadline->format('d M') }}</span>
            @else
                <span class="pub-card__date"><x-icon name="pin" :size="13" /> {{ \Illuminate\Support\Str::limit($location, 16) }}</span>
            @endif
        </div>
        @if ($listing->opportunityDetails?->application_method === \App\Enums\ApplicationMethod::Plexha)
            <span class="pub-card__apply">Apply in Plexha <x-icon name="arrow-up-right" :size="12" /></span>
        @endif
    </div>
</a>
