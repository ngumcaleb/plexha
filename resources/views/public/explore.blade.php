<x-layout.app title="Explore Buea" description="Search approved offers, internships, scholarships and events in Buea.">
    @php
        $activeType = $validated['type'] ?? '';
        $activeCategory = $validated['category'] ?? '';
        $activeSort = $validated['sort'] ?? 'recent';
    @endphp

    <div class="pub-wrap pub-wrap--page">
        <header class="pub-explore-head">
            <span class="pub-eyebrow">The Plexha board</span>
            <h1>Explore Buea</h1>
            <p>Offers, opportunities and events from verified local businesses.</p>
        </header>

        <form class="pub-filterbar" action="{{ route('public.explore') }}" method="GET" role="search">
            <label>
                <span>Search</span>
                <input type="search" name="q" value="{{ $validated['q'] ?? '' }}" placeholder="Listings or businesses">
            </label>
            <label>
                <span>Type</span>
                <select name="type">
                    <option value="">All types</option>
                    <option value="offer" @selected($activeType === 'offer')>Offers &amp; discounts</option>
                    <option value="opportunity" @selected($activeType === 'opportunity')>Opportunities</option>
                    <option value="event" @selected($activeType === 'event')>Events</option>
                </select>
            </label>
            <label>
                <span>Category</span>
                <select name="category">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected($activeCategory === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Sort</span>
                <select name="sort">
                    <option value="recent" @selected($activeSort === 'recent')>Most recent</option>
                    <option value="ending_soon" @selected($activeSort === 'ending_soon')>Ending soon</option>
                </select>
            </label>
            <button class="pub-btn pub-btn--primary" type="submit"><x-icon name="search" :size="16" /> Search</button>
        </form>

        <nav class="pub-tabbar" aria-label="Filter by listing type">
            <a class="{{ $activeType === '' ? 'is-active' : '' }}" href="{{ route('public.explore', array_merge(request()->query(), ['type' => null])) }}">All listings</a>
            <a class="{{ $activeType === 'offer' ? 'is-active' : '' }}" href="{{ route('public.explore', array_merge(request()->query(), ['type' => 'offer'])) }}">Offers &amp; discounts</a>
            <a class="{{ $activeType === 'opportunity' ? 'is-active' : '' }}" href="{{ route('public.explore', array_merge(request()->query(), ['type' => 'opportunity'])) }}">Opportunities</a>
            <a class="{{ $activeType === 'event' ? 'is-active' : '' }}" href="{{ route('public.explore', array_merge(request()->query(), ['type' => 'event'])) }}">Events</a>
        </nav>

        @if ($categories->isNotEmpty())
            <nav class="pub-cats pub-cats--inline" aria-label="Filter by category">
                @foreach ($categories as $category)
                    <a class="{{ $activeCategory === $category->slug ? 'is-active' : '' }}" href="{{ route('public.explore', array_merge(request()->query(), ['category' => $activeCategory === $category->slug ? null : $category->slug])) }}">{{ $category->name }}</a>
                @endforeach
            </nav>
        @endif

        <div class="pub-results-bar">
            <h2>{{ $listings->total() }} {{ \Illuminate\Support\Str::plural('listing', $listings->total()) }}</h2>
            <p>Only approved, active listings appear here.</p>
        </div>

        @if ($listings->isNotEmpty())
            <div class="pub-grid pub-grid--3">
                @foreach ($listings as $listing)
                    <x-discovery.listing-card :listing="$listing" />
                @endforeach
            </div>
            <x-ui.pagination :paginator="$listings" />
        @else
            <div class="pub-empty">
                <x-icon name="search" :size="30" />
                <div>
                    <h2>Nothing matches these filters</h2>
                    <p>Try a different category or clear your search to see everything on the board.</p>
                </div>
                <a class="pub-btn pub-btn--secondary" href="{{ route('public.explore') }}">Clear filters</a>
            </div>
        @endif
    </div>
</x-layout.app>
