<x-layout.admin :title="$business->name">
    <x-admin.page-header :title="$business->name" :subtitle="'Submitted by '.$business->owner->name.' ('.$business->owner->email.')'">
        <x-ui.status-badge :status="$business->verification_status->value" />
        <x-ui.button :href="route('public.businesses.show', $business->slug)" variant="secondary" size="sm" rel="noopener" target="_blank">Public page ↗</x-ui.button>
    </x-admin.page-header>

    <div class="grid grid--2" style="align-items:start">
        <div class="stack">
            <x-ui.card>
                <div class="stack">
                    <h2>Business details</h2>
                    <div class="fact-list">
                        <div class="fact"><span class="fact__label">Category</span><span class="fact__value">{{ $business->category?->name ?? '—' }}</span></div>
                        <div class="fact"><span class="fact__label">Phone</span><span class="fact__value">{{ $business->phone ?: '—' }}</span></div>
                        <div class="fact"><span class="fact__label">Email</span><span class="fact__value">{{ $business->email ?: '—' }}</span></div>
                        <div class="fact"><span class="fact__label">Website</span><span class="fact__value">{{ $business->website ?: '—' }}</span></div>
                        <div class="fact"><span class="fact__label">Address / location</span><span class="fact__value">{{ $business->address ?: $business->location_text ?: '—' }}</span></div>
                    </div>
                    @if ($business->description)<p style="white-space:pre-line">{{ $business->description }}</p>@endif
                    @if ($business->logo_path)<img src="{{ asset('storage/'.$business->logo_path) }}" alt="Logo" style="max-width:160px;border-radius:12px;border:1px solid var(--border)">@endif
                    @if ($business->cover_path)<img src="{{ asset('storage/'.$business->cover_path) }}" alt="Cover" style="max-width:100%;border-radius:12px;border:1px solid var(--border)">@endif
                </div>
            </x-ui.card>

            <x-ui.card>
                <div class="stack">
                    <h2>Listings ({{ $business->listings->count() }})</h2>
                    @forelse ($business->listings as $listing)
                        <div class="row row--between" style="border-top:1px solid var(--border);padding-top:12px">
                            <div>
                                <a href="{{ route('admin.listings.show', $listing) }}" style="font-weight:600">{{ $listing->title }}</a>
                                <div class="small muted">{{ $listing->type->label() }} · {{ $listing->category->name }}</div>
                            </div>
                            <x-ui.status-badge :status="$listing->status->value" />
                        </div>
                    @empty
                        <p class="small muted">No listings submitted yet.</p>
                    @endforelse
                </div>
            </x-ui.card>
        </div>

        <div class="stack">
            <x-ui.card>
                <div class="stack">
                    <h2>Moderation decision</h2>
                    <form method="POST" action="{{ route('admin.businesses.moderate', $business) }}" class="stack">
                        @csrf
                        <x-ui.field label="Status" name="status" type="select" :required="true" :value="old('status', $business->verification_status->value)" :options="['pending' => 'Pending', 'verified' => 'Verified', 'rejected' => 'Rejected', 'suspended' => 'Suspended']" />
                        <x-ui.field label="Reason (required when rejecting or suspending)" name="reason" type="textarea" :value="old('reason')" />
                        <x-ui.button type="submit">Save decision &amp; notify owner</x-ui.button>
                    </form>
                </div>
            </x-ui.card>

            <x-ui.card>
                <div class="stack">
                    <h2>Review history</h2>
                    @forelse ($history as $action)
                        <div class="small" style="border-top:1px solid var(--border);padding-top:10px">
                            <strong>{{ $action->action }}</strong> · {{ $action->from_status ?: 'none' }} → {{ $action->to_status ?: '—' }}
                            <div class="muted">{{ $action->reviewer?->name ?? 'System' }} · {{ $action->created_at->format('d M Y H:i') }} UTC</div>
                            @if ($action->reason)<div style="margin-top:4px">{{ $action->reason }}</div>@endif
                        </div>
                    @empty
                        <p class="small muted">No review actions recorded.</p>
                    @endforelse
                </div>
            </x-ui.card>
        </div>
    </div>
</x-layout.admin>
