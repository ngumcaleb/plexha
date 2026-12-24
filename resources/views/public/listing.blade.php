@php
    $image = collect($listing->media)->first();
    $offer = $listing->offerDetails;
    $opportunity = $listing->opportunityDetails;
    $description = \Illuminate\Support\Str::limit(strip_tags($listing->description), 160);
@endphp

<x-layout.app :title="$listing->title" :description="$description" :ogImage="$image ? asset('storage/'.$image) : null">
    <div class="public-three-column public-three-column--listing">
        <aside class="public-social-sidebar public-social-sidebar--left">
            <section class="public-sidebar-panel public-business-profile-card">
                @if ($listing->business->logo_path)
                    <img class="public-business-profile-card__logo" src="{{ asset('storage/'.$listing->business->logo_path) }}" alt="{{ $listing->business->name }}">
                @else
                    <span class="public-business-profile-card__logo public-business-profile-card__logo--fallback">{{ strtoupper(substr($listing->business->name, 0, 2)) }}</span>
                @endif
                <h2>{{ $listing->business->name }}</h2>
                <span class="public-business-verified"><span aria-hidden="true">✓</span> Verified business</span>
                <p>{{ $listing->business->category?->name ?? 'Local business' }}</p>
                <a href="{{ route('public.businesses.show', $listing->business->slug) }}">View business profile</a>
            </section>
            <section class="public-sidebar-panel public-side-nav-panel">
                <h2>More to explore</h2>
                <a class="public-side-nav-item" href="{{ route('public.explore', ['type' => $listing->type->value]) }}"><span class="public-side-nav-item__icon">⌕</span>More {{ strtolower($listing->type->label()) }}s</a>
                <a class="public-side-nav-item" href="{{ route('public.explore', ['category' => $listing->category->slug]) }}"><span class="public-side-nav-item__icon">▤</span>{{ $listing->category->name }}</a>
                <a class="public-side-nav-item" href="{{ route('public.explore') }}"><span class="public-side-nav-item__icon">←</span>Back to explore</a>
            </section>
        </aside>

        <main class="public-social-feed">
            <a href="{{ route('public.explore') }}" class="public-back-link">← Back to explore</a>
            <article class="public-listing-article">
                @if ($image)
                    <img class="public-listing-article__image" src="{{ asset('storage/'.$image) }}" alt="{{ $listing->title }}">
                @endif
                <div class="public-listing-article__content">
                    <div class="public-listing-article__badges">
                        <x-ui.badge variant="cobalt">{{ $listing->type->label() }}</x-ui.badge>
                        <x-ui.badge variant="neutral">{{ $listing->category->name }}</x-ui.badge>
                        @if ($listing->featured_at)<x-ui.badge variant="lime">Featured</x-ui.badge>@endif
                    </div>
                    <h1>{{ $listing->title }}</h1>
                    <p class="public-listing-article__byline">Posted by <a href="{{ route('public.businesses.show', $listing->business->slug) }}">{{ $listing->business->name }}</a> <span>·</span> Verified business</p>

                    @if ($offer)
                        <div class="public-listing-benefit"><strong>{{ $offer->benefitLabel() }}</strong><span>{{ $offer->redemption_method->label() }}</span></div>
                    @endif

                    <div class="public-listing-article__description">{{ $listing->description }}</div>

                    @if ($listing->terms)
                        <section class="public-listing-article__section"><h2>Terms &amp; conditions</h2><p>{{ $listing->terms }}</p></section>
                    @endif

                    @if ($offer)
                        <section class="public-listing-article__section"><h2>How to redeem</h2>
                            <p class="public-listing-article__muted">{{ $offer->redemption_method->label() }}</p>
                            @if ($offer->redemption_instructions)<p>{{ $offer->redemption_instructions }}</p>@endif
                            <p class="public-listing-article__muted">Redemption is handled directly by {{ $listing->business->name }}. Plexha does not process payments or guarantee redemption.</p>
                        </section>
                    @endif

                    @if ($opportunity && $opportunity->application_method !== \App\Enums\ApplicationMethod::Plexha)
                        <section class="public-listing-article__section"><h2>Application details</h2>
                            @if ($opportunity->organisation_name)<p><strong>Organisation:</strong> {{ $opportunity->organisation_name }}</p>@endif
                            @if ($opportunity->eligibility)<div><strong>Eligibility</strong><p>{{ $opportunity->eligibility }}</p></div>@endif
                            <p><strong>Method:</strong> {{ $opportunity->application_method->label() }}</p>
                            @if ($opportunity->application_method === \App\Enums\ApplicationMethod::ExternalLink && $opportunity->application_url)
                                <x-ui.button :href="$opportunity->application_url" rel="noopener noreferrer nofollow" target="_blank">Apply via external link ↗</x-ui.button>
                            @elseif ($opportunity->applicationHref('Application: '.$listing->title))
                                <x-ui.button :href="$opportunity->applicationHref('Application: '.$listing->title)">Apply by email ↗</x-ui.button>
                                @if ($opportunity->application_contact && $opportunity->application_contact !== $opportunity->applicationEmail())<p class="public-listing-article__muted">{{ $opportunity->application_contact }}</p>@endif
                            @elseif ($opportunity->application_contact)
                                <p><strong>Contact:</strong> {{ $opportunity->application_contact }}</p>
                            @endif
                        </section>
                    @endif

                    @if ($opportunity?->application_method === \App\Enums\ApplicationMethod::Plexha)
                        @include('public.partials.opportunity-application-form', ['listing' => $listing, 'opportunity' => $opportunity, 'hasApplied' => $hasApplied])
                    @endif

                    @if ($listing->external_url)
                        <x-ui.button :href="$listing->external_url" variant="secondary" rel="noopener noreferrer nofollow" target="_blank">More information ↗</x-ui.button>
                    @endif

                    <div class="public-listing-article__actions">
                        <button type="button" class="btn btn--secondary btn--sm" onclick="navigator.clipboard?.writeText('{{ $listing->publicPath() }}').then(() => this.textContent = 'Link copied')">Copy share link</button>
                        @if (auth()->check() && auth()->user()->role->value === 'student')
                            <form method="POST" action="{{ route('student.saved.store', $listing->id) }}">@csrf<button class="btn btn--secondary btn--sm" type="submit">Save listing</button></form>
                        @else
                            <a href="{{ route('portal.login') }}" class="btn btn--secondary btn--sm">Save listing</a>
                        @endif
                    </div>
                </div>
            </article>
        </main>

        <aside class="public-social-sidebar public-social-sidebar--right">
            <section class="public-sidebar-panel public-listing-facts">
                <div class="public-sidebar-panel__heading"><h2>Listing details</h2></div>
                @if ($listing->start_date)<div class="public-listing-fact"><small>Starts</small><strong>{{ $listing->start_date->format('d M Y') }}</strong></div>@endif
                @if ($listing->end_date)<div class="public-listing-fact"><small>Valid until</small><strong>{{ $listing->end_date->format('d M Y') }}</strong></div>@endif
                @if ($listing->deadline)<div class="public-listing-fact"><small>Application deadline</small><strong>{{ $listing->deadline->format('d M Y') }}</strong></div>@endif
                @if ($listing->event_date)<div class="public-listing-fact"><small>Event date &amp; time</small><strong>{{ $listing->event_date->format('d M Y, H:i') }} UTC</strong></div>@endif
                @if ($listing->location || $listing->is_remote)<div class="public-listing-fact"><small>Location</small><strong>{{ $listing->is_remote ? 'Remote / Online' : $listing->location }}</strong></div>@endif
                <div class="public-listing-fact"><small>Published by</small><strong><a href="{{ route('public.businesses.show', $listing->business->slug) }}">{{ $listing->business->name }}</a></strong></div>
            </section>

            @if ($related->isNotEmpty())
                <section class="public-sidebar-panel public-related-panel">
                    <div class="public-sidebar-panel__heading"><h2>Related listings</h2></div>
                    @foreach ($related as $item)
                        <a class="public-related-item" href="{{ $item->publicPath() }}">
                            <span class="public-related-item__type">{{ $item->type->label() }}</span>
                            <strong>{{ $item->title }}</strong>
                            <small>{{ $item->business->name }}</small>
                        </a>
                    @endforeach
                </section>
            @endif

            <details class="public-sidebar-panel public-report-panel">
                <summary>Report this listing</summary>
                <form method="POST" action="{{ route('public.listings.report', $listing->slug) }}" class="public-filter-form">
                    @csrf
                    <x-ui.field label="Reason" name="reason" type="select" :required="true" :options="['inaccurate' => 'Inaccurate information', 'expired' => 'No longer available', 'inappropriate' => 'Inappropriate content', 'suspicious' => 'Suspicious listing', 'other' => 'Other']" />
                    <x-ui.field label="Details" name="details" type="textarea" placeholder="Tell us more (optional)" />
                    <x-ui.button type="submit" variant="secondary" size="sm">Submit report</x-ui.button>
                </form>
            </details>
        </aside>
    </div>
</x-layout.app>
