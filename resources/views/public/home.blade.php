<x-layout.app title="Discover Buea" description="Find student discounts, internships, scholarships and events from verified businesses in Buea, Cameroon.">
    @php
        $featuredIds = $featured->modelKeys();
        $fresh = $recent->reject(fn ($listing) => in_array($listing->id, $featuredIds, true));
        $hasListings = $featured->isNotEmpty() || $fresh->isNotEmpty();
        $user = auth()->user();
    @endphp

    <div class="pub-wrap">
        <section class="pub-hero" aria-labelledby="home-title">
            <div class="pub-hero__copy">
                <span class="pub-hero__kicker">Buea, Cameroon · Local discovery</span>
                <h1 id="home-title">Deals, gigs and events in <em>Buea</em>.</h1>
                <p class="pub-hero__lede">Student discounts, internships, scholarships and events from verified local businesses — reviewed before they go live.</p>
                <form class="pub-search" action="{{ route('public.explore') }}" method="GET" role="search">
                    <x-icon name="search" :size="20" />
                    <label class="sr-only" for="home-search">Search listings and businesses</label>
                    <input id="home-search" type="search" name="q" placeholder="Search deals, places, internships…" autocomplete="off">
                    <button type="submit">Search</button>
                </form>
            </div>
            <aside class="pub-hero__aside" aria-label="Plexha board snapshot">
                <div>
                    <span class="pub-hero__aside-label">On the board today</span>
                    <dl class="pub-stats">
                        <div><dt>Active listings</dt><dd>{{ $stats['listings'] }}</dd></div>
                        <div><dt>Verified businesses</dt><dd>{{ $stats['businesses'] }}</dd></div>
                        <div><dt>Categories</dt><dd>{{ $stats['categories'] }}</dd></div>
                    </dl>
                </div>
                <p class="pub-hero__aside-note"><x-icon name="shield" :size="15" /> businesses verified · listings reviewed</p>
            </aside>
        </section>

        @if ($categories->isNotEmpty())
            <nav class="pub-cats" aria-label="Popular categories">
                @foreach ($categories->take(8) as $category)
                    <a href="{{ route('public.explore', ['category' => $category->slug]) }}">
                        <x-icon name="{{ match ($category->type) { 'offer' => 'tag', 'event' => 'calendar', default => 'briefcase' } }}" :size="15" />
                        <span>{{ $category->name }}</span>
                    </a>
                @endforeach
                <a href="{{ route('public.explore') }}"><x-icon name="grid" :size="15" /> All categories</a>
            </nav>
        @endif

        <div class="pub-layout">
            <div class="pub-main">
                @if ($featured->isNotEmpty())
                    <section class="pub-section pub-section--first" aria-labelledby="featured-title">
                        <div class="pub-section__head">
                            <div>
                                <span class="pub-eyebrow">Picked by Plexha</span>
                                <h2 id="featured-title">Featured around Buea</h2>
                            </div>
                            <a href="{{ route('public.explore') }}">See all <x-icon name="arrow-right" :size="14" /></a>
                        </div>
                        <div class="pub-grid">
                            @foreach ($featured->take(5) as $index => $listing)
                                <x-discovery.listing-card :listing="$listing" :featured="true" @class(['pub-card--lead' => $index === 0]) />
                            @endforeach
                        </div>
                    </section>
                @endif

                @if ($fresh->isNotEmpty())
                    <section class="pub-section" aria-labelledby="recent-title">
                        <div class="pub-section__head">
                            <div>
                                <span class="pub-eyebrow">Just published</span>
                                <h2 id="recent-title">Fresh on the board</h2>
                            </div>
                            <a href="{{ route('public.explore', ['sort' => 'recent']) }}">Browse all <x-icon name="arrow-right" :size="14" /></a>
                        </div>
                        <div class="pub-grid">
                            @foreach ($fresh as $listing)
                                <x-discovery.listing-card :listing="$listing" />
                            @endforeach
                        </div>
                    </section>
                @endif

                @unless ($hasListings)
                    <section class="pub-section pub-section--first">
                        <div class="pub-empty">
                            <x-icon name="inbox" :size="30" />
                            <div>
                                <h2>The Buea board is getting ready</h2>
                                <p>New offers and opportunities appear here once they have been reviewed by our team.</p>
                            </div>
                            <a class="pub-btn pub-btn--secondary" href="{{ route('public.explore') }}">Explore categories</a>
                        </div>
                    </section>
                @endunless
            </div>

            <aside class="pub-rail" aria-label="Discover more">
                @if ($user && $user->role->value === 'student')
                    <section class="pub-panel">
                        <span class="pub-eyebrow">Your Plexha</span>
                        <h2 class="pub-panel__title">{{ $user->name }}</h2>
                        <p class="pub-panel__text">Keep track of the deals and opportunities you want to come back to.</p>
                        <a class="pub-btn pub-btn--primary pub-btn--block" href="{{ route('student.saved') }}">View saved listings <x-icon name="arrow-right" :size="15" /></a>
                    </section>
                @else
                    <section class="pub-panel pub-panel--cta">
                        <span class="pub-eyebrow">Welcome to Plexha</span>
                        <h2 class="pub-panel__title">Save what you find.</h2>
                        <p class="pub-panel__text">Sign in to keep track of listings and apply for opportunities on Plexha.</p>
                        <a class="pub-btn pub-btn--ink pub-btn--block" href="{{ route('portal.login') }}">Sign in <x-icon name="arrow-right" :size="15" /></a>
                        <a class="pub-panel__link" href="{{ route('student.register') }}">Create a student account</a>
                    </section>
                @endif

                @if ($localBusinesses->isNotEmpty())
                    <section class="pub-panel">
                        <div class="pub-panel__head">
                            <h2>Verified businesses</h2>
                            <a href="{{ route('public.explore') }}">Explore</a>
                        </div>
                        <div class="pub-business-list">
                            @foreach ($localBusinesses->take(5) as $business)
                                <a class="pub-business-row" href="{{ route('public.businesses.show', $business) }}">
                                    @if ($business->logo_path)
                                        <img src="{{ asset('storage/'.$business->logo_path) }}" alt="" loading="lazy">
                                    @else
                                        <span>{{ strtoupper(substr($business->name, 0, 1)) }}</span>
                                    @endif
                                    <span class="pub-business-row__info">
                                        <strong>{{ $business->name }}</strong>
                                        <small>{{ $business->category?->name ?? 'Local business' }}</small>
                                    </span>
                                    <x-icon name="chevron-right" :size="15" />
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                @unless ($user && $user->role->value === 'student')
                    <section class="pub-panel pub-panel--business">
                        <span class="pub-eyebrow">For local businesses</span>
                        <h2 class="pub-panel__title">Put your business on the board.</h2>
                        <p class="pub-panel__text">Share student discounts, internships and events with people in Buea.</p>
                        <a class="pub-btn pub-btn--lime pub-btn--block" href="{{ route('business.register') }}">List your business <x-icon name="arrow-up-right" :size="15" /></a>
                    </section>
                @endunless
            </aside>
        </div>
    </div>
</x-layout.app>
