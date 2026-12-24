@php
    $image = collect($listing->media)->first();
    $offer = $listing->offerDetails;
    $opportunity = $listing->opportunityDetails;
    $description = \Illuminate\Support\Str::limit(strip_tags($listing->description), 160);
@endphp

<x-layout.app :title="$listing->title" :description="$description" :ogImage="$image ? asset('storage/'.$image) : null">
    <div class="pub-wrap pub-wrap--page">
        <nav class="pub-crumbs" aria-label="Breadcrumb">
            <a href="{{ route('public.home') }}">Home</a>
            <x-icon name="chevron-right" :size="13" />
            <a href="{{ route('public.explore') }}">Explore</a>
            <x-icon name="chevron-right" :size="13" />
            <a href="{{ route('public.explore', ['category' => $listing->category->slug]) }}">{{ $listing->category->name }}</a>
        </nav>

        <div class="pub-layout">
            <article class="pub-article">
                @if ($image)
                    <img class="pub-article__image" src="{{ asset('storage/'.$image) }}" alt="{{ $listing->title }}">
                @endif
                <div class="pub-article__body">
                    <div class="pub-tags">
                        <span class="pub-tag pub-tag--blue">{{ $listing->type->label() }}</span>
                        <span class="pub-tag pub-tag--neutral">{{ $listing->category->name }}</span>
                        @if ($listing->featured_at)<span class="pub-tag pub-tag--lime"><x-icon name="spark" :size="12" /> Featured</span>@endif
                    </div>

                    <div>
                        <h1>{{ $listing->title }}</h1>
                        <p class="pub-article__byline">
                            Posted by <a href="{{ route('public.businesses.show', $listing->business->slug) }}">{{ $listing->business->name }}</a>
                            <span class="pub-verified"><x-icon name="check-circle" :size="15" /> Verified business</span>
                        </p>
                    </div>

                    @if ($offer)
                        <div class="pub-benefit">
                            <strong>{{ $offer->benefitLabel() }}</strong>
                            <span>{{ $offer->redemption_method->label() }}</span>
                        </div>
                    @endif

                    <div class="pub-article__text">{{ $listing->description }}</div>

                    @if ($listing->terms)
                        <section class="pub-article__section">
                            <h2>Terms &amp; conditions</h2>
                            <p>{{ $listing->terms }}</p>
                        </section>
                    @endif

                    @if ($offer)
                        <section class="pub-article__section">
                            <h2>How to redeem</h2>
                            <p><strong>{{ $offer->redemption_method->label() }}</strong></p>
                            @if ($offer->redemption_instructions)<p>{{ $offer->redemption_instructions }}</p>@endif
                            <p class="pub-note">Redemption is handled directly by {{ $listing->business->name }}. Plexha does not process payments or guarantee redemption.</p>
                        </section>
                    @endif

                    @if ($opportunity && $opportunity->application_method !== \App\Enums\ApplicationMethod::Plexha)
                        <section class="pub-article__section">
                            <h2>Application details</h2>
                            @if ($opportunity->organisation_name)<p><strong>Organisation:</strong> {{ $opportunity->organisation_name }}</p>@endif
                            @if ($opportunity->eligibility)<div><strong>Eligibility</strong><p class="pub-article__text">{{ $opportunity->eligibility }}</p></div>@endif
                            <p><strong>Method:</strong> {{ $opportunity->application_method->label() }}</p>
                            @if ($opportunity->application_method === \App\Enums\ApplicationMethod::ExternalLink && $opportunity->application_url)
                                <x-ui.button :href="$opportunity->application_url" rel="noopener noreferrer nofollow" target="_blank">Apply via external link <x-icon name="arrow-up-right" :size="15" /></x-ui.button>
                            @elseif ($opportunity->applicationHref('Application: '.$listing->title))
                                <x-ui.button :href="$opportunity->applicationHref('Application: '.$listing->title)">Apply by email <x-icon name="arrow-up-right" :size="15" /></x-ui.button>
                                @if ($opportunity->application_contact && $opportunity->application_contact !== $opportunity->applicationEmail())<p class="pub-note">{{ $opportunity->application_contact }}</p>@endif
                            @elseif ($opportunity->application_contact)
                                <p><strong>Contact:</strong> {{ $opportunity->application_contact }}</p>
                            @endif
                        </section>
                    @endif

                    @if ($opportunity?->application_method === \App\Enums\ApplicationMethod::Plexha)
                        @include('public.partials.opportunity-application-form', ['listing' => $listing, 'opportunity' => $opportunity, 'hasApplied' => $hasApplied])
                    @endif

                    @if ($listing->external_url)
                        <x-ui.button :href="$listing->external_url" variant="secondary" rel="noopener noreferrer nofollow" target="_blank">More information <x-icon name="arrow-up-right" :size="15" /></x-ui.button>
                    @endif

                    <div class="pub-article__actions">
                        <button type="button" class="pub-btn pub-btn--secondary" onclick="navigator.clipboard?.writeText('{{ $listing->publicPath() }}').then(() => this.textContent = 'Link copied')"><x-icon name="share" :size="15" /> Copy share link</button>
                        @if (auth()->check() && auth()->user()->role->value === 'student')
                            <form method="POST" action="{{ route('student.saved.store', $listing->id) }}">@csrf<button class="pub-btn pub-btn--secondary" type="submit"><x-icon name="bookmark" :size="15" /> Save listing</button></form>
                        @else
                            <a href="{{ route('portal.login') }}" class="pub-btn pub-btn--secondary"><x-icon name="bookmark" :size="15" /> Save listing</a>
                        @endif
                    </div>
                </div>
            </article>

            <aside class="pub-rail" aria-label="Listing details">
                <section class="pub-panel">
                    <div class="pub-panel__head"><h2>At a glance</h2></div>
                    <dl class="pub-facts">
                        @if ($listing->start_date)<div class="pub-fact"><dt>Starts</dt><dd>{{ $listing->start_date->format('d M Y') }}</dd></div>@endif
                        @if ($listing->end_date)<div class="pub-fact"><dt>Valid until</dt><dd>{{ $listing->end_date->format('d M Y') }}</dd></div>@endif
                        @if ($listing->deadline)<div class="pub-fact"><dt>Application deadline</dt><dd>{{ $listing->deadline->format('d M Y') }}</dd></div>@endif
                        @if ($listing->event_date)<div class="pub-fact"><dt>Event date &amp; time</dt><dd>{{ $listing->event_date->format('d M Y, H:i') }} UTC</dd></div>@endif
                        @if ($listing->location || $listing->is_remote)<div class="pub-fact"><dt>Location</dt><dd>{{ $listing->is_remote ? 'Remote / Online' : $listing->location }}</dd></div>@endif
                        <div class="pub-fact"><dt>Published by</dt><dd><a href="{{ route('public.businesses.show', $listing->business->slug) }}">{{ $listing->business->name }}</a></dd></div>
                    </dl>
                </section>

                @if ($related->isNotEmpty())
                    <section class="pub-panel">
                        <div class="pub-panel__head"><h2>More like this</h2></div>
                        <div class="pub-related">
                            @foreach ($related as $item)
                                <a class="pub-related__item" href="{{ $item->publicPath() }}">
                                    <span class="pub-related__type">{{ $item->type->label() }} · {{ $item->category->name }}</span>
                                    <strong>{{ $item->title }}</strong>
                                    <small>{{ $item->business->name }}</small>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                <details class="pub-panel pub-report">
                    <summary><x-icon name="flag" :size="15" /> Report this listing</summary>
                    <form method="POST" action="{{ route('public.listings.report', $listing->slug) }}" class="pub-report__body">
                        @csrf
                        <x-ui.field label="Reason" name="reason" type="select" :required="true" :options="['inaccurate' => 'Inaccurate information', 'expired' => 'No longer available', 'inappropriate' => 'Inappropriate content', 'suspicious' => 'Suspicious listing', 'other' => 'Other']" />
                        <x-ui.field label="Details" name="details" type="textarea" placeholder="Tell us more (optional)" />
                        <x-ui.button type="submit" variant="secondary" size="sm">Submit report</x-ui.button>
                    </form>
                </details>
            </aside>
        </div>
    </div>
</x-layout.app>
