<x-layout.portal portal="business" title="My listings">
    <div class="section-head"><div><span class="eyebrow">Manage your content</span><h2>Listings</h2><p class="muted">Drafts and submitted listings are visible only to you until approved.</p></div><a class="btn btn--primary" href="{{ route('business.listings.create') }}">Create listing</a></div>
    <form method="GET" class="card portal-filter"><div class="grid grid--3"><div class="field"><label class="label" for="status">Status</label><select class="select" id="status" name="status"><option value="all" @selected($status === 'all')>All statuses</option>@foreach (\App\Enums\ListingStatus::cases() as $state)<option value="{{ $state->value }}" @selected($status === $state->value)>{{ $state->label() }}</option>@endforeach<option value="active" @selected($status === 'active')>Active</option></select></div><div class="field"><label class="label" for="type">Type</label><select class="select" id="type" name="type"><option value="">All types</option>@foreach (\App\Enums\ListingType::cases() as $type)<option value="{{ $type->value }}" @selected(($validated['type'] ?? '') === $type->value)>{{ $type->label() }}</option>@endforeach</select></div><x-ui.field label="Search titles" name="q" :value="$validated['q'] ?? ''" /></div><div class="row" style="margin-top:16px"><x-ui.button type="submit" size="sm">Filter</x-ui.button><a class="btn btn--ghost btn--sm" href="{{ route('business.listings.index') }}">Clear</a></div></form>
    <div class="card table-wrap portal-listings-table"><table class="table"><thead><tr><th>Listing</th><th>Type</th><th>Status</th><th>Updated</th><th></th></tr></thead><tbody>
        @forelse ($listings as $listing)<tr><td><strong>{{ $listing->title }}</strong><div class="small muted">{{ $listing->category->name }}</div></td><td>{{ $listing->type->label() }}</td><td><x-ui.status-badge :status="$listing->status->value" /></td><td>{{ $listing->updated_at->format('d M Y') }}</td><td><a href="{{ route('business.listings.show', $listing->id) }}">Manage →</a></td></tr>
        @empty<tr><td colspan="5"><div class="portal-table-empty"><strong>No listings match this view.</strong><p class="small muted">Try another filter or create a new listing.</p></div></td></tr>@endforelse
    </tbody></table></div>
    <div class="business-mobile-listings business-mobile-listings--index">
        @forelse ($listings as $listing)
            <a class="card business-mobile-listing-card" href="{{ route('business.listings.show', $listing->id) }}">
                @if ($image = collect($listing->media)->first())<img class="business-mobile-listing-card__image" src="{{ asset('storage/'.$image) }}" alt="" loading="lazy">@else<div class="business-mobile-listing-card__placeholder">{{ strtoupper(substr($business->name, 0, 2)) }}</div>@endif
                <div class="business-mobile-listing-card__top"><div><strong>{{ $listing->title }}</strong><span class="small muted">{{ $listing->category->name }} · {{ $listing->opportunityDetails?->opportunity_type?->label() ?? $listing->type->label() }}</span></div><x-ui.status-badge :status="$listing->status->value" /></div>
                <span class="small muted">Updated {{ $listing->updated_at->format('d M Y') }}</span><span class="business-mobile-listing-card__action">Manage listing <span aria-hidden="true">→</span></span>
            </a>
        @empty
            <div class="card business-mobile-listing-empty"><strong>No listings match this view.</strong><p class="small muted">Try another filter or create a new listing.</p><a class="btn btn--primary btn--sm" href="{{ route('business.listings.create') }}">Create listing</a></div>
        @endforelse
    </div>
    {{ $listings->links('components.ui.pagination') }}
</x-layout.portal>
