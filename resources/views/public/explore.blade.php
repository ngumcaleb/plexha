<x-layout.app title="Explore" description="Search and filter approved offers, internships, scholarships, training and events in Buea.">
    <div class="page">
        <div class="container stack stack--lg">
            <div class="stack stack--sm">
                <span class="eyebrow">Discovery</span>
                <h1>Explore listings</h1>
                <p class="muted">Only approved, active listings appear here.</p>
            </div>

            <x-ui.card>
                <form method="GET" action="{{ route('public.explore') }}" class="stack">
                    <div class="grid grid--3">
                        <x-ui.field label="Search" name="q" :value="$validated['q'] ?? null" placeholder="Discount, internship, business…" />
                        <x-ui.field label="Type" name="type" type="select" :value="$validated['type'] ?? null" :options="['offer' => 'Offers & discounts', 'opportunity' => 'Opportunities', 'event' => 'Events']" />
                        <x-ui.field label="Category" name="category" type="select" :value="$validated['category'] ?? null" :options="$categories->pluck('name', 'slug')->all()" />
                    </div>
                    <div class="row row--between">
                        <x-ui.field label="Sort" name="sort" type="select" :value="$validated['sort'] ?? 'recent'" :options="['recent' => 'Most recent', 'ending_soon' => 'Ending soon']" />
                        <div class="row">
                            <x-ui.button variant="secondary" href="{{ route('public.explore') }}">Reset</x-ui.button>
                            <x-ui.button type="submit">Apply filters</x-ui.button>
                        </div>
                    </div>
                </form>
            </x-ui.card>

            @if ($listings->isNotEmpty())
                <div class="grid grid--cards">
                    @foreach ($listings as $listing)
                        <x-listing.card :listing="$listing" />
                    @endforeach
                </div>
                <x-ui.pagination :paginator="$listings" />
            @else
                <x-ui.empty title="Nothing matches your filters" description="Try a different search term or clear your filters." :href="route('public.explore')" label="Clear filters" />
            @endif
        </div>
    </div>
</x-layout.app>
