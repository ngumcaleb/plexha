<x-layout.admin :title="$listing->title">
    <x-admin.page-header :title="$listing->title" :subtitle="$listing->business->name.' · '.$listing->type->label().' · '.$listing->category->name">
        <x-ui.status-badge :status="$listing->status->value" />
        @if ($listing->isCurrentlyActive())
            <x-ui.button :href="route('public.listings.show', $listing->slug)" variant="secondary" size="sm" rel="noopener" target="_blank">Public page ↗</x-ui.button>
        @endif
    </x-admin.page-header>

    <div class="grid grid--2" style="align-items:start">
        <div class="stack">
            <x-ui.card>
                <div class="stack">
                    <h2>Submission</h2>
                    <div class="fact-list">
                        @if ($listing->offerDetails)
                            <div class="fact"><span class="fact__label">Benefit</span><span class="fact__value">{{ $listing->offerDetails->benefitLabel() }}</span></div>
                            <div class="fact"><span class="fact__label">Redemption</span><span class="fact__value">{{ $listing->offerDetails->redemption_method->label() }}</span></div>
                            @if ($listing->offerDetails->redemption_instructions)<div class="fact"><span class="fact__label">Instructions</span><span class="fact__value">{{ $listing->offerDetails->redemption_instructions }}</span></div>@endif
                        @endif
                        @if ($listing->opportunityDetails)
                            <div class="fact"><span class="fact__label">Application</span><span class="fact__value">{{ $listing->opportunityDetails->application_method->label() }}</span></div>
                            <div class="fact"><span class="fact__label">Destination</span><span class="fact__value">@if ($listing->opportunityDetails->applicationHref('Application: '.$listing->title))
                                    <a href="{{ $listing->opportunityDetails->applicationHref('Application: '.$listing->title) }}" @if ($listing->opportunityDetails->application_url) rel="noopener noreferrer nofollow" target="_blank" @endif>{{ $listing->opportunityDetails->applicationTarget() }}</a>
                                @else
                                    {{ $listing->opportunityDetails->applicationTarget() ?? '—' }}
                                @endif</span></div>
                            @if ($listing->opportunityDetails->eligibility)<div class="fact"><span class="fact__label">Eligibility</span><span class="fact__value">{{ $listing->opportunityDetails->eligibility }}</span></div>@endif
                        @endif
                        <div class="fact"><span class="fact__label">Start / End / Deadline</span><span class="fact__value">{{ $listing->start_date?->format('d M Y') ?? '—' }} / {{ $listing->end_date?->format('d M Y') ?? '—' }} / {{ $listing->deadline?->format('d M Y') ?? '—' }}</span></div>
                        @if ($listing->event_date)<div class="fact"><span class="fact__label">Event date</span><span class="fact__value">{{ $listing->event_date->format('d M Y H:i') }} UTC</span></div>@endif
                        <div class="fact"><span class="fact__label">Location</span><span class="fact__value">{{ $listing->is_remote ? 'Remote / Online' : ($listing->location ?: '—') }}</span></div>
                        @if ($listing->external_url)<div class="fact"><span class="fact__label">External URL</span><span class="fact__value"><a href="{{ $listing->external_url }}" rel="noopener noreferrer nofollow" target="_blank">{{ $listing->external_url }}</a></span></div>@endif
                    </div>
                    <div><strong>Description</strong><p style="white-space:pre-line;margin-top:6px">{{ $listing->description }}</p></div>
                    @if ($listing->terms)<div><strong>Terms</strong><p style="white-space:pre-line;margin-top:6px">{{ $listing->terms }}</p></div>@endif
                </div>
            </x-ui.card>

            @if ($listing->media)
                <x-ui.card>
                    <h2 style="margin-bottom:12px">Media</h2>
                    <div class="grid grid--2">
                        @foreach ($listing->media as $image)
                            <img src="{{ asset('storage/'.$image) }}" alt="Listing media" style="border-radius:12px;border:1px solid var(--border);width:100%">
                        @endforeach
                    </div>
                </x-ui.card>
            @endif
        </div>

        <div class="stack">
            <x-ui.card>
                <div class="stack">
                    <h2>Moderation decision</h2>
                    @if ($listing->rejection_reason)
                        <x-ui.alert type="warning" :message="'Current feedback: '.$listing->rejection_reason" />
                    @endif
                    <form method="POST" action="{{ route('admin.listings.moderate', $listing) }}" class="stack">
                        @csrf
                        <x-ui.field label="Action" name="action" type="select" :required="true" :options="['approve' => 'Approve', 'reject' => 'Reject with reason', 'request_correction' => 'Return for correction', 'pause' => 'Pause', 'archive' => 'Archive']" />
                        <x-ui.field label="Reason / feedback" name="reason" type="textarea" :value="old('reason')" help="Required when rejecting or requesting correction; shared with the business." />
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
                        <p class="small muted">No review actions yet.</p>
                    @endforelse
                </div>
            </x-ui.card>
        </div>
    </div>
</x-layout.admin>
