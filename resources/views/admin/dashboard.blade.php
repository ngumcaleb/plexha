<x-layout.admin title="Dashboard">
    <div class="stack stack--lg">
        <div class="grid grid--4">
            <x-ui.card class="metric"><div class="metric__value">{{ $counts['pending_businesses'] }}</div><div class="metric__label">Pending businesses</div></x-ui.card>
            <x-ui.card class="metric"><div class="metric__value">{{ $counts['pending_listings'] }}</div><div class="metric__label">Listings awaiting review</div></x-ui.card>
            <x-ui.card class="metric"><div class="metric__value">{{ $counts['open_reports'] }}</div><div class="metric__label">Open reports</div></x-ui.card>
            <x-ui.card class="metric"><div class="metric__value">{{ $counts['active_listings'] }}</div><div class="metric__label">Approved active listings</div></x-ui.card>
        </div>

        <div class="grid grid--2">
            <x-ui.card>
                <div class="stack">
                    <div class="row row--between"><h2>Recent submissions</h2><a class="small" href="{{ route('admin.listings.index') }}">Review queue →</a></div>
                    @forelse ($recentListings as $listing)
                        <div class="row row--between" style="border-top:1px solid var(--border);padding-top:12px">
                            <div class="stack stack--sm">
                                <a href="{{ route('admin.listings.show', $listing) }}" style="font-weight:600">{{ $listing->title }}</a>
                                <span class="small muted">{{ $listing->business->name }} · {{ $listing->category->name }}</span>
                            </div>
                            <x-ui.status-badge :status="$listing->status->value" />
                        </div>
                    @empty
                        <p class="small muted">No listings awaiting review.</p>
                    @endforelse
                </div>
            </x-ui.card>

            <x-ui.card>
                <div class="stack">
                    <div class="row row--between"><h2>Pending businesses</h2><a class="small" href="{{ route('admin.businesses.index', ['status' => 'pending']) }}">All businesses →</a></div>
                    @forelse ($recentBusinesses as $business)
                        <div class="row row--between" style="border-top:1px solid var(--border);padding-top:12px">
                            <div class="stack stack--sm">
                                <a href="{{ route('admin.businesses.show', $business) }}" style="font-weight:600">{{ $business->name }}</a>
                                <span class="small muted">{{ $business->owner->name }} · {{ $business->owner->email }}</span>
                            </div>
                            <x-ui.status-badge :status="$business->verification_status->value" />
                        </div>
                    @empty
                        <p class="small muted">No businesses awaiting verification.</p>
                    @endforelse
                </div>
            </x-ui.card>
        </div>
    </div>
</x-layout.admin>
