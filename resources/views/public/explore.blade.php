<x-layout.app title="Explore Buea" description="Search approved offers, internships, scholarships, training and events in Buea.">
    <div class="public-three-column public-three-column--explore">
        <aside class="public-social-sidebar public-social-sidebar--left">
            <section class="public-sidebar-panel public-side-nav-panel">
                <h2>Explore Plexha</h2>
                <a class="public-side-nav-item is-active" href="{{ route('public.explore') }}"><span class="public-side-nav-item__icon">⌕</span>All listings</a>
                <a class="public-side-nav-item" href="{{ route('public.explore', ['type' => 'offer']) }}"><span class="public-side-nav-item__icon">%</span>Offers &amp; discounts</a>
                <a class="public-side-nav-item" href="{{ route('public.explore', ['type' => 'opportunity']) }}"><span class="public-side-nav-item__icon">↗</span>Opportunities</a>
                <a class="public-side-nav-item" href="{{ route('public.explore', ['type' => 'event']) }}"><span class="public-side-nav-item__icon">◷</span>Events</a>
            </section>

            <section class="public-sidebar-panel public-category-panel">
                <div class="public-sidebar-panel__heading"><h2>Categories</h2></div>
                @foreach ($categories as $category)
                    <a class="public-category-link {{ ($validated['category'] ?? null) === $category->slug ? 'is-active' : '' }}" href="{{ route('public.explore', array_merge(request()->query(), ['category' => $category->slug])) }}">
                        <span class="public-category-link__dot public-category-link__dot--{{ $category->type }}"></span>
                        <span>{{ $category->name }}</span>
                    </a>
                @endforeach
            </section>
        </aside>

        <main class="public-social-feed">
            <section class="public-search-hero" aria-labelledby="explore-title">
                <span class="public-search-hero__eyebrow">DISCOVER BUEA</span>
                <h1 id="explore-title">Explore local listings.</h1>
                <p>Browse active offers, opportunities and events reviewed by Plexha.</p>
                <form class="public-search-form" action="{{ route('public.explore') }}" method="GET" role="search">
                    <label class="sr-only" for="explore-search">Search listings and businesses</label>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>
                    <input id="explore-search" type="search" name="q" value="{{ $validated['q'] ?? '' }}" placeholder="Search listings or businesses">
                    @if (isset($validated['type']))<input type="hidden" name="type" value="{{ $validated['type'] }}">@endif
                    @if (isset($validated['category']))<input type="hidden" name="category" value="{{ $validated['category'] }}">@endif
                    <button type="submit">Search</button>
                </form>
            </section>

            <div class="public-results-heading"><div><h2>{{ $listings->total() }} {{ \Illuminate\Support\Str::plural('listing', $listings->total()) }}</h2><p>Only approved, active listings appear in this feed.</p></div></div>

            @if ($listings->isNotEmpty())
                <div class="public-feed-list">
                    @foreach ($listings as $listing)
                        <x-discovery.listing-card :listing="$listing" />
                    @endforeach
                </div>
                <x-ui.pagination :paginator="$listings" />
            @else
                <section class="public-feed-empty">
                    <div class="public-feed-empty__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5.5h16v13H4zM8 9h8M8 12h5M8 15h3"/></svg></div>
                    <div><h2>Nothing matches these filters.</h2><p>Try another category or clear the filters.</p></div>
                    <a href="{{ route('public.explore') }}">Clear filters</a>
                </section>
            @endif
        </main>

        <aside class="public-social-sidebar public-social-sidebar--right">
            <section class="public-sidebar-panel public-explore-filter">
                <div class="public-sidebar-panel__heading"><h2>Refine your feed</h2></div>
                <form method="GET" action="{{ route('public.explore') }}" class="public-filter-form">
                    <input type="hidden" name="q" value="{{ $validated['q'] ?? '' }}">
                    <label class="public-filter-field"><span>Listing type</span>
                        <select name="type">
                            <option value="">All types</option>
                            <option value="offer" @selected(($validated['type'] ?? '') === 'offer')>Offers &amp; discounts</option>
                            <option value="opportunity" @selected(($validated['type'] ?? '') === 'opportunity')>Opportunities</option>
                            <option value="event" @selected(($validated['type'] ?? '') === 'event')>Events</option>
                        </select>
                    </label>
                    <label class="public-filter-field"><span>Category</span>
                        <select name="category">
                            <option value="">All categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->slug }}" @selected(($validated['category'] ?? '') === $category->slug)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="public-filter-field"><span>Sort by</span>
                        <select name="sort">
                            <option value="recent" @selected(($validated['sort'] ?? 'recent') === 'recent')>Most recent</option>
                            <option value="ending_soon" @selected(($validated['sort'] ?? '') === 'ending_soon')>Ending soon</option>
                        </select>
                    </label>
                    <button class="public-sidebar-primary" type="submit">Apply filters</button>
                    <a class="public-sidebar-secondary" href="{{ route('public.explore') }}">Reset filters</a>
                </form>
            </section>

            <section class="public-sidebar-panel public-trust-panel">
                <span class="public-trust-panel__mark" aria-hidden="true">✓</span>
                <h2>Reviewed before publishing</h2>
                <p>Listings stay private until an administrator approves them.</p>
            </section>
        </aside>
    </div>
</x-layout.app>
