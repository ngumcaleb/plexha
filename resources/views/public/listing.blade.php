@php
$image = collect($listing->media)->first();
$offer = $listing->offerDetails;
$opportunity = $listing->opportunityDetails;
$description = \Illuminate\Support\Str::limit(strip_tags($listing->description), 160);
@endphp

<x-layout.app :title="$listing->title" :description="$description" :ogImage="$image ? asset('storage/'.$image) : null">
    <div class="page">
        <div class="container--narrow container stack stack--lg">
            <div class="row">
                <a href="{{ route('public.explore') }}" class="small">← Back to explore</a>
            </div>

            <div class="detail-hero">
                <div class="stack">
                    <div class="row">
                        <x-ui.badge variant="cobalt">{{ $listing->type->label() }}</x-ui.badge>
                        <x-ui.badge variant="neutral">{{ $listing->category->name }}</x-ui.badge>
                        @if ($listing->featured_at)<x-ui.badge variant="lime">Featured</x-ui.badge>@endif
                    </div>
                    <h1>{{ $listing->title }}</h1>
                    <div class="row small">
                        <span>By <a href="{{ route('public.businesses.show', $listing->business->slug) }}">{{ $listing->business->name }}</a></span>
                        @if ($listing->business->verification_status->value === 'verified')<x-ui.badge variant="success">Verified</x-ui.badge>@endif
                    </div>
                    @if ($offer)
                        <div class="alert alert--success"><strong>Benefit:</strong> {{ $offer->benefitLabel() }} · {{ $offer->redemption_method->label() }}</div>
                    @endif
                    <div style="white-space:pre-line">{{ $listing->description }}</div>

                    @if ($listing->terms)
                        <div class="stack stack--sm">
                            <h2 style="font-size:17px">Terms &amp; conditions</h2>
                            <p style="white-space:pre-line">{{ $listing->terms }}</p>
                        </div>
                    @endif

                    @if ($offer)
                        <x-ui.card>
                            <div class="stack">
                                <h2 style="font-size:17px">How to redeem</h2>
                                <p class="small muted">{{ $offer->redemption_method->label() }}</p>
                                @if ($offer->redemption_instructions)
                                    <p style="white-space:pre-line">{{ $offer->redemption_instructions }}</p>
                                @endif
                                <p class="small muted">Redemption is handled directly by {{ $listing->business->name }}. Plexha does not process payments or guarantee redemption.</p>
                            </div>
                        </x-ui.card>
                    @endif

                    @if ($opportunity && $opportunity->application_method !== \App\Enums\ApplicationMethod::Plexha)
                        <x-ui.card>
                            <div class="stack">
                                <h2 style="font-size:17px">Application details</h2>
                                @if ($opportunity->organisation_name)<p><strong>Organisation:</strong> {{ $opportunity->organisation_name }}</p>@endif
                                @if ($opportunity->eligibility)<div><strong>Eligibility</strong><p style="white-space:pre-line;margin-top:6px">{{ $opportunity->eligibility }}</p></div>@endif
                                <p><strong>Method:</strong> {{ $opportunity->application_method->label() }}</p>
                                @if ($opportunity->application_method === \App\Enums\ApplicationMethod::ExternalLink && $opportunity->application_url)
                                    <x-ui.button :href="$opportunity->application_url" rel="noopener noreferrer nofollow" target="_blank">Apply via external link ↗</x-ui.button>
                                @elseif ($opportunity->applicationHref('Application: '.$listing->title))
                                    <x-ui.button :href="$opportunity->applicationHref('Application: '.$listing->title)">Apply by email ↗</x-ui.button>
                                    @if ($opportunity->application_contact && $opportunity->application_contact !== $opportunity->applicationEmail())
                                        <p class="small muted">{{ $opportunity->application_contact }}</p>
                                    @endif
                                @elseif ($opportunity->application_contact)
                                    <p><strong>Contact:</strong> {{ $opportunity->application_contact }}</p>
                                @endif
                            </div>
                        </x-ui.card>
                    @endif

                    @if ($opportunity?->application_method === \App\Enums\ApplicationMethod::Plexha)
                        @include('public.partials.opportunity-application-form', ['listing' => $listing, 'opportunity' => $opportunity, 'hasApplied' => $hasApplied])
                    @endif

                    @if ($listing->external_url)
                        <x-ui.button :href="$listing->external_url" variant="secondary" rel="noopener noreferrer nofollow" target="_blank">More information ↗</x-ui.button>
                    @endif

                    <div class="row small muted">
                        <button type="button" class="btn btn--secondary btn--sm" onclick="navigator.clipboard?.writeText('{{ $listing->publicPath() }}').then(() => this.textContent = 'Link copied')">Copy share link</button>
                        @if (auth()->check() && auth()->user()->role->value === 'student')
                            <form method="POST" action="{{ route('student.saved.store', $listing->id) }}">@csrf<button class="btn btn--secondary btn--sm" type="submit">Save listing</button></form>
                        @else
                            <a href="{{ route('student.login') }}" class="btn btn--secondary btn--sm">Save listing</a>
                        @endif
                        <a href="{{ route('public.explore', ['type' => $listing->type->value]) }}">More {{ strtolower($listing->type->label()) }}s</a>
                    </div>
                </div>

                <div class="stack">
                    @if ($image)
                        <div class="detail-media"><img src="{{ asset('storage/'.$image) }}" alt="{{ $listing->title }}"></div>
                    @endif
                    <x-ui.card>
                        <div class="fact-list">
                            @if ($listing->start_date)
                                <div class="fact"><span class="fact__label">Starts</span><span class="fact__value">{{ $listing->start_date->format('d M Y') }}</span></div>
                            @endif
                            @if ($listing->end_date)
                                <div class="fact"><span class="fact__label">Valid until</span><span class="fact__value">{{ $listing->end_date->format('d M Y') }}</span></div>
                            @endif
                            @if ($listing->deadline)
                                <div class="fact"><span class="fact__label">Application deadline</span><span class="fact__value">{{ $listing->deadline->format('d M Y') }}</span></div>
                            @endif
                            @if ($listing->event_date)
                                <div class="fact"><span class="fact__label">Event date &amp; time</span><span class="fact__value">{{ $listing->event_date->format('d M Y, H:i') }} UTC</span></div>
                            @endif
                            @if ($listing->location || $listing->is_remote)
                                <div class="fact"><span class="fact__label">Location</span><span class="fact__value">{{ $listing->is_remote ? 'Remote / Online' : $listing->location }}</span></div>
                            @endif
                            <div class="fact"><span class="fact__label">Published by</span><span class="fact__value"><a href="{{ route('public.businesses.show', $listing->business->slug) }}">{{ $listing->business->name }}</a></span></div>
                        </div>
                    </x-ui.card>

                    <details class="card card--pad">
                        <summary style="cursor:pointer;font-weight:600;font-size:14px">Report this listing</summary>
                        <form method="POST" action="{{ route('public.listings.report', $listing->slug) }}" class="stack stack--sm" style="margin-top:16px">
                            @csrf
                            <x-ui.field label="Reason" name="reason" type="select" :required="true" :options="['inaccurate' => 'Inaccurate information', 'expired' => 'No longer available', 'inappropriate' => 'Inappropriate content', 'suspicious' => 'Suspicious listing', 'other' => 'Other']" />
                            <x-ui.field label="Details" name="details" type="textarea" placeholder="Tell us more (optional)" />
                            <x-ui.button type="submit" variant="secondary" size="sm">Submit report</x-ui.button>
                        </form>
                    </details>
                </div>
            </div>

            @if ($related->isNotEmpty())
                <section>
                    <div class="section-head"><h2>Related listings</h2></div>
                    <div class="grid grid--cards">
                        @foreach ($related as $item)
                            <x-listing.card :listing="$item" />
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
</x-layout.app>
