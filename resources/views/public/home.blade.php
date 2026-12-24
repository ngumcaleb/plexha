<x-layout.app title="Discover Buea" description="Find local businesses, offers and opportunities in Buea, Cameroon.">
    @php
        $featuredIds = $featured->modelKeys();
        $fresh = $recent->reject(fn ($listing) => in_array($listing->id, $featuredIds, true));
        $hasListings = $featured->isNotEmpty() || $fresh->isNotEmpty();
    @endphp

    <div class="plexha-home">
        <div class="plexha-home__inner">
            <section class="plexha-home-intro" aria-labelledby="plexha-home-title">
                <div class="plexha-home-intro__copy">
                    <p class="plexha-home-intro__location">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2.2"/></svg>
                        Buea, Cameroon
                    </p>
                    <h1 id="plexha-home-title">Find your place in <span>Buea.</span></h1>
                    <p>Local finds, student deals and opportunities worth knowing about.</p>
                </div>

                <form class="plexha-home-search" action="{{ route('public.explore') }}" method="GET" role="search">
                    <label class="sr-only" for="home-search">Search businesses and listings</label>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>
                    <input id="home-search" type="search" name="q" placeholder="Search places, deals, jobs" autocomplete="off">
                    <button type="submit">Search</button>
                </form>
            </section>

            <nav class="plexha-home-filters" aria-label="Browse Plexha">
                <a class="is-active" href="{{ route('public.explore') }}">For you</a>
                <a href="{{ route('public.explore', ['type' => 'offer']) }}">Offers</a>
                <a href="{{ route('public.explore', ['type' => 'opportunity']) }}">Opportunities</a>
                <a href="{{ route('public.explore', ['type' => 'event']) }}">Events</a>
            </nav>

            @if ($categories->isNotEmpty())
                <section class="plexha-home-section" aria-labelledby="plexha-category-title">
                    <div class="plexha-home-section__heading">
                        <div><h2 id="plexha-category-title">Explore categories</h2><p>Start with what matters to you.</p></div>
                        <a href="{{ route('public.explore') }}">View all</a>
                    </div>
                    <div class="plexha-category-rail">
                        @foreach ($categories->take(10) as $category)
                            <a class="plexha-category" href="{{ route('public.explore', ['category' => $category->slug]) }}">
                                <span class="plexha-category__icon plexha-category__icon--{{ $category->type }}" aria-hidden="true">
                                    @if ($category->type === 'offer')
                                        <svg viewBox="0 0 24 24"><path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L3.4 13.4a2 2 0 0 1 0-2.8l7.2-7.2a2 2 0 0 1 1.4-.6H19a2 2 0 0 1 2 2v7a2 2 0 0 1-.4 1.6Z"/><circle cx="16" cy="8" r="1.2"/></svg>
                                    @elseif ($category->type === 'event')
                                        <svg viewBox="0 0 24 24"><rect x="3.5" y="5" width="17" height="16" rx="2"/><path d="M7.5 3v4M16.5 3v4M3.5 10h17M8 14h3M8 17h6"/></svg>
                                    @else
                                        <svg viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18M10 12v2h4v-2"/></svg>
                                    @endif
                                </span>
                                <span class="plexha-category__name">{{ $category->name }}</span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($featured->isNotEmpty())
                <section class="plexha-home-section" aria-labelledby="plexha-featured-title">
                    <div class="plexha-home-section__heading">
                        <div><h2 id="plexha-featured-title">Featured around Buea</h2><p>Selected local offers and opportunities.</p></div>
                        <a href="{{ route('public.explore') }}">See all</a>
                    </div>
                    <div class="plexha-listing-rail">
                        @foreach ($featured as $listing)
                            <x-discovery.listing-card :listing="$listing" />
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($fresh->isNotEmpty())
                <section class="plexha-home-section" aria-labelledby="plexha-latest-title">
                    <div class="plexha-home-section__heading">
                        <div><h2 id="plexha-latest-title">Recently added</h2><p>New from businesses and organisations in Buea.</p></div>
                        <a href="{{ route('public.explore', ['sort' => 'recent']) }}">See all</a>
                    </div>
                    <div class="plexha-listing-grid">
                        @foreach ($fresh as $listing)
                            <x-discovery.listing-card :listing="$listing" />
                        @endforeach
                    </div>
                </section>
            @endif

            @unless ($hasListings)
                <section class="plexha-feed-empty" aria-label="No public listings yet">
                    <div class="plexha-feed-empty__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M4 5.5h16v13H4zM8 9h8M8 12h5M8 15h3"/></svg>
                    </div>
                    <div><h2>More to discover soon</h2><p>There are no public listings yet. New posts appear here after review.</p></div>
                    <a href="{{ route('public.explore') }}">Browse all categories</a>
                </section>
            @endunless

            @if ($localBusinesses->isNotEmpty())
                <section class="plexha-home-section" aria-labelledby="plexha-business-title">
                    <div class="plexha-home-section__heading">
                        <div><h2 id="plexha-business-title">Local businesses</h2><p>Meet verified places around town.</p></div>
                        <a href="{{ route('public.explore') }}">Explore</a>
                    </div>
                    <div class="plexha-business-rail">
                        @foreach ($localBusinesses as $business)
                            <a class="plexha-business-card" href="{{ route('public.businesses.show', $business) }}">
                                @if ($business->cover_path)
                                    <img class="plexha-business-card__cover" src="{{ asset('storage/'.$business->cover_path) }}" alt="" loading="lazy">
                                @else
                                    <span class="plexha-business-card__cover plexha-business-card__cover--plain" aria-hidden="true"></span>
                                @endif
                                <span class="plexha-business-card__identity">
                                    @if ($business->logo_path)
                                        <img src="{{ asset('storage/'.$business->logo_path) }}" alt="" loading="lazy">
                                    @else
                                        <span>{{ strtoupper(substr($business->name, 0, 1)) }}</span>
                                    @endif
                                </span>
                                <span class="plexha-business-card__name">{{ $business->name }}</span>
                                <span class="plexha-business-card__meta">{{ $business->category?->name ?? 'Local business' }}<span aria-hidden="true"> · </span>{{ $business->location_text ?: 'Buea' }}</span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

            @unless (auth()->check() && auth()->user()->role->value === 'student')
                <aside class="plexha-business-prompt">
                    <div><strong>Own a business in Buea?</strong><span>List your offers and reach local customers.</span></div>
                    <a href="{{ route('business.register') }}">Join Plexha <span aria-hidden="true">→</span></a>
                </aside>
            @endunless
        </div>
    </div>
</x-layout.app>
