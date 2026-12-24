<x-layout.app title="Discover Buea" description="Find local businesses, offers and opportunities in Buea, Cameroon.">
    @php
        $featuredIds = $featured->modelKeys();
        $fresh = $recent->reject(fn ($listing) => in_array($listing->id, $featuredIds, true));
        $hasListings = $featured->isNotEmpty() || $fresh->isNotEmpty();
    @endphp

    <div class="public-three-column public-three-column--home">
        <aside class="public-social-sidebar public-social-sidebar--left">
            @if (auth()->check() && auth()->user()->role->value === 'student')
                <section class="public-sidebar-panel public-profile-panel">
                    <div class="public-profile-panel__avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <h2>{{ auth()->user()->name }}</h2>
                    <p>Discover more around Buea</p>
                    <a href="{{ route('student.profile') }}">View your profile</a>
                </section>
            @else
                <section class="public-sidebar-panel public-join-panel">
                    <span class="public-sidebar-kicker">Welcome to Plexha</span>
                    <h2>Good things happen close by.</h2>
                    <p>Sign in to save places, follow opportunities and apply to local listings.</p>
                    <a class="public-sidebar-primary" href="{{ route('portal.login') }}">Sign in</a>
                    <a class="public-sidebar-secondary" href="{{ route('student.register') }}">Create a student account</a>
                </section>
            @endif

            <section class="public-sidebar-panel public-side-nav-panel">
                <h2>Discover</h2>
                <a class="public-side-nav-item is-active" href="{{ route('public.home') }}"><span class="public-side-nav-item__icon">⌂</span>For you</a>
                <a class="public-side-nav-item" href="{{ route('public.explore') }}"><span class="public-side-nav-item__icon">⌕</span>Explore all</a>
                <a class="public-side-nav-item" href="{{ route('public.explore', ['type' => 'offer']) }}"><span class="public-side-nav-item__icon">%</span>Offers &amp; discounts</a>
                <a class="public-side-nav-item" href="{{ route('public.explore', ['type' => 'opportunity']) }}"><span class="public-side-nav-item__icon">↗</span>Opportunities</a>
                <a class="public-side-nav-item" href="{{ route('public.explore', ['type' => 'event']) }}"><span class="public-side-nav-item__icon">◷</span>Events</a>
            </section>

            @if ($categories->isNotEmpty())
                <section class="public-sidebar-panel public-category-panel">
                    <div class="public-sidebar-panel__heading"><h2>Categories</h2><a href="{{ route('public.explore') }}">See all</a></div>
                    @foreach ($categories->take(7) as $category)
                        <a class="public-category-link" href="{{ route('public.explore', ['category' => $category->slug]) }}">
                            <span class="public-category-link__dot public-category-link__dot--{{ $category->type }}"></span>
                            <span>{{ $category->name }}</span>
                        </a>
                    @endforeach
                </section>
            @endif
        </aside>

        <main class="public-social-feed">
            <section class="public-search-hero" aria-labelledby="public-home-title">
                <span class="public-search-hero__eyebrow">BUEA, CAMEROON</span>
                <h1 id="public-home-title">Find your next good thing.</h1>
                <p>Local places, student deals and opportunities in one feed.</p>
                <form class="public-search-form" action="{{ route('public.explore') }}" method="GET" role="search">
                    <label class="sr-only" for="home-search">Search businesses and listings</label>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>
                    <input id="home-search" type="search" name="q" placeholder="Search deals, places, internships..." autocomplete="off">
                    <button type="submit">Search</button>
                </form>
            </section>

            <nav class="public-feed-tabs" aria-label="Browse listing types">
                <a class="is-active" href="{{ route('public.home') }}">For you</a>
                <a href="{{ route('public.explore', ['type' => 'offer']) }}">Offers</a>
                <a href="{{ route('public.explore', ['type' => 'opportunity']) }}">Opportunities</a>
                <a href="{{ route('public.explore', ['type' => 'event']) }}">Events</a>
            </nav>

            @if ($categories->isNotEmpty())
                <nav class="public-quick-categories" aria-label="Popular categories">
                    @foreach ($categories->take(6) as $category)
                        <a href="{{ route('public.explore', ['category' => $category->slug]) }}">{{ $category->name }} <span aria-hidden="true">→</span></a>
                    @endforeach
                </nav>
            @endif

            @if ($featured->isNotEmpty())
                <section class="public-feed-section" aria-labelledby="public-featured-title">
                    <div class="public-feed-section__heading"><div><h2 id="public-featured-title">Featured around Buea</h2><p>Listings selected by the Plexha team.</p></div><a href="{{ route('public.explore') }}">See all</a></div>
                    <div class="public-feed-list">
                        @foreach ($featured as $listing)
                            <x-discovery.listing-card :listing="$listing" />
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($fresh->isNotEmpty())
                <section class="public-feed-section" aria-labelledby="public-recent-title">
                    <div class="public-feed-section__heading"><div><h2 id="public-recent-title">Recently added</h2><p>Fresh listings from verified local businesses.</p></div><a href="{{ route('public.explore', ['sort' => 'recent']) }}">See all</a></div>
                    <div class="public-feed-list">
                        @foreach ($fresh as $listing)
                            <x-discovery.listing-card :listing="$listing" />
                        @endforeach
                    </div>
                </section>
            @endif

            @unless ($hasListings)
                <section class="public-feed-empty">
                    <div class="public-feed-empty__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5.5h16v13H4zM8 9h8M8 12h5M8 15h3"/></svg></div>
                    <div><h2>Your Buea feed is getting ready.</h2><p>New listings appear here after they have been reviewed.</p></div>
                    <a href="{{ route('public.explore') }}">Browse categories</a>
                </section>
            @endunless
        </main>

        <aside class="public-social-sidebar public-social-sidebar--right">
            @if ($localBusinesses->isNotEmpty())
                <section class="public-sidebar-panel">
                    <div class="public-sidebar-panel__heading"><h2>Local businesses</h2><span>{{ $localBusinesses->count() }}</span></div>
                    <p class="public-sidebar-panel__subtext">Verified places around Buea.</p>
                    <div class="public-business-list">
                        @foreach ($localBusinesses->take(5) as $business)
                            <a class="public-business-row" href="{{ route('public.businesses.show', $business) }}">
                                @if ($business->logo_path)
                                    <img src="{{ asset('storage/'.$business->logo_path) }}" alt="" loading="lazy">
                                @else
                                    <span class="public-business-row__avatar">{{ strtoupper(substr($business->name, 0, 1)) }}</span>
                                @endif
                                <span><strong>{{ $business->name }}</strong><small>{{ $business->category?->name ?? 'Local business' }}</small></span>
                                <span class="public-business-row__arrow" aria-hidden="true">›</span>
                            </a>
                        @endforeach
                    </div>
                    <a class="public-sidebar-link" href="{{ route('public.explore') }}">Explore the feed <span aria-hidden="true">→</span></a>
                </section>
            @endif

            <section class="public-sidebar-panel public-trust-panel">
                <span class="public-trust-panel__mark" aria-hidden="true">✓</span>
                <h2>Listings you can trust</h2>
                <p>Businesses are verified and every listing is reviewed before it appears publicly.</p>
            </section>

            @unless (auth()->check() && auth()->user()->role->value === 'student')
                <section class="public-sidebar-panel public-business-cta">
                    <span class="public-sidebar-kicker">For local businesses</span>
                    <h2>Reach more people in Buea.</h2>
                    <a class="public-sidebar-primary" href="{{ route('business.register') }}">List your business</a>
                </section>
            @endunless
        </aside>
    </div>
</x-layout.app>
