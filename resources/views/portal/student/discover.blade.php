<x-layout.student-app title="Discover">
    <div class="student-page-heading"><span class="eyebrow">Find something good</span><h1>Discover</h1><p>Offers, opportunities and events from verified local businesses.</p></div>
    <form method="GET" action="{{ route('student.discover') }}" class="student-discovery-form">
        <label class="student-search student-search--large"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5" /></svg><input type="search" name="q" value="{{ $validated['q'] ?? '' }}" placeholder="What are you looking for?" aria-label="Search offers and opportunities"><button type="submit">Search</button></label>
        @if (!empty($validated['featured']))<input type="hidden" name="featured" value="1">@endif
        <div class="student-filter-chips" aria-label="Filter by type">
            <a class="student-filter-chip {{ empty($validated['type']) ? 'is-active' : '' }}" href="{{ route('student.discover', array_filter(['q' => $validated['q'] ?? null, 'category' => $validated['category'] ?? null, 'featured' => $validated['featured'] ?? null])) }}">Everything</a>
            @foreach (['offer' => 'Deals', 'opportunity' => 'Opportunities', 'event' => 'Events'] as $type => $label)
                <a class="student-filter-chip {{ ($validated['type'] ?? null) === $type ? 'is-active' : '' }}" href="{{ route('student.discover', array_filter(['q' => $validated['q'] ?? null, 'type' => $type, 'category' => $validated['category'] ?? null, 'featured' => $validated['featured'] ?? null])) }}">{{ $label }}</a>
            @endforeach
        </div>
        <div class="student-discovery-controls"><label class="field"><span class="label">Category</span><select name="category" class="select"><option value="">All categories</option>@foreach ($categories as $category)<option value="{{ $category->slug }}" @selected(($validated['category'] ?? '') === $category->slug)>{{ $category->name }}</option>@endforeach</select></label><label class="field"><span class="label">Sort by</span><select name="sort" class="select"><option value="recent" @selected(($validated['sort'] ?? 'recent') === 'recent')>Recently added</option><option value="ending_soon" @selected(($validated['sort'] ?? '') === 'ending_soon')>Ending soon</option></select></label><button type="submit" class="btn btn--secondary btn--sm">Apply filters</button>@if (count(array_filter($validated)))<a href="{{ route('student.discover') }}" class="small">Clear</a>@endif</div>
    </form>
    <div class="student-results-heading"><h2>{{ number_format($listings->total()) }} {{ \Illuminate\Support\Str::plural('result', $listings->total()) }}</h2><span class="small muted">Buea, Cameroon</span></div>
    @if ($listings->isNotEmpty())
        <div class="student-discovery-grid">@foreach ($listings as $listing)<article class="student-discovery-item"><x-listing.card :listing="$listing" /><form method="POST" action="{{ route('student.saved.store', $listing->id) }}">@csrf<button class="student-save-button" type="submit" @disabled($listing->is_saved)>@if ($listing->is_saved)✓ Saved @else♡ Save @endif</button></form></article>@endforeach</div>
        {{ $listings->links('components.ui.pagination') }}
    @else<x-ui.empty title="No matches this time" description="Try another search or clear a filter to see more from around Buea." label="Clear filters" :href="route('student.discover')" />@endif
</x-layout.student-app>
