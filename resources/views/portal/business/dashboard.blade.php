<x-layout.portal portal="business" title="Business overview">
    <div class="portal-status-banner business-overview-hero {{ $business->verification_status->value === 'verified' ? 'portal-status-banner--success' : 'portal-status-banner--pending' }}">
        <div><span class="eyebrow">Business verification</span><h2>{{ ucfirst(str_replace('_', ' ', $business->verification_status->value)) }}</h2><p>{{ $business->verification_status->value === 'verified' ? 'Your business can publish approved listings on Plexha.' : 'Your profile is being reviewed. You can prepare listings while you wait.' }}</p></div>
        <a href="{{ route('business.profile') }}" class="btn btn--secondary btn--sm">Manage profile</a>
    </div>
    <div class="grid grid--4 portal-stats">
        @foreach (['approved' => 'Approved', 'pending_review' => 'In review', 'draft' => 'Drafts', 'rejected' => 'Needs attention'] as $key => $label)
            <a href="{{ route('business.listings.index', ['status' => $key]) }}" class="card portal-stat"><span class="small muted">{{ $label }}</span><strong>{{ $counts[$key] ?? 0 }}</strong><span class="small">View listings →</span></a>
        @endforeach
    </div>
    <section class="portal-section">
        <div class="section-head"><div><span class="eyebrow">Recent activity</span><h2>Your listings</h2></div><div class="row"><a href="{{ route('business.listings.index') }}" class="btn btn--secondary btn--sm">All listings</a><a href="{{ route('business.listings.create') }}" class="btn btn--primary btn--sm">Create listing</a></div></div>
        @if ($listings->isNotEmpty())
            <div class="card table-wrap business-dashboard-table"><table class="table"><thead><tr><th>Listing</th><th>Status</th><th>Last updated</th><th></th></tr></thead><tbody>
                @foreach ($listings as $listing)<tr><td><strong>{{ $listing->title }}</strong><div class="small muted">{{ $listing->type->label() }} · {{ $listing->category->name }}</div></td><td><x-ui.status-badge :status="$listing->status->value" /></td><td>{{ $listing->updated_at->format('d M Y') }}</td><td><a href="{{ route('business.listings.show', $listing->id) }}">Open →</a></td></tr>@endforeach
            </tbody></table></div>
            <div class="business-mobile-listings business-mobile-listings--dashboard">
                @foreach ($listings as $listing)
                    <a class="card business-mobile-listing-card" href="{{ route('business.listings.show', $listing->id) }}">
                        @if ($image = collect($listing->media)->first())<img class="business-mobile-listing-card__image" src="{{ asset('storage/'.$image) }}" alt="" loading="lazy">@else<div class="business-mobile-listing-card__placeholder">{{ strtoupper(substr($business->name, 0, 2)) }}</div>@endif
                        <div class="business-mobile-listing-card__top"><div><strong>{{ $listing->title }}</strong><span class="small muted">{{ $listing->category->name }} · {{ $listing->opportunityDetails?->opportunity_type?->label() ?? $listing->type->label() }}</span></div><x-ui.status-badge :status="$listing->status->value" /></div>
                        <span class="small muted">Updated {{ $listing->updated_at->format('d M Y') }}</span><span class="business-mobile-listing-card__action">Open listing <span aria-hidden="true">→</span></span>
                    </a>
                @endforeach
            </div>
        @else<x-ui.empty title="Create your first listing" description="Share a student offer, opportunity or event with the Buea community." label="Create listing" :href="route('business.listings.create')" />@endif
    </section>
    <section class="portal-section"><div class="section-head"><div><span class="eyebrow">Review history</span><h2>Latest business updates</h2></div></div>
        @if ($reviewHistory->isNotEmpty())<div class="card portal-form-card portal-timeline">@foreach ($reviewHistory as $action)<div class="portal-timeline__item"><strong>{{ str($action->action)->replace('_', ' ')->headline() }}</strong><span class="small muted">{{ $action->created_at->format('d M Y, H:i') }}@if ($action->reviewer) · {{ $action->reviewer->name }}@endif</span>@if ($action->reason)<p class="small">{{ $action->reason }}</p>@endif</div>@endforeach</div>@else<p class="muted small">Updates about your business review will appear here.</p>@endif
    </section>
</x-layout.portal>
