<x-layout.app title="Discover Buea" description="Find student discounts, local businesses, internships, scholarships, training and events in Buea, Cameroon.">
    <div class="page">
        <div class="container stack stack--lg">
            <section class="hero">
                <div class="hero__grid">
                    <div>
                        <span class="hero__chip">Made for Buea students</span>
                        <h1 style="margin-top:16px">Find what's happening around you.</h1>
                        <p>Real discounts from local businesses, plus internships, scholarships, training and events — reviewed before they go live.</p>
                        <div class="row hero__actions">
                            <x-ui.button href="{{ route('public.explore') }}">Explore listings</x-ui.button>
                            <x-ui.button href="#categories" variant="secondary">Browse categories</x-ui.button>
                        </div>
                    </div>
                    <div class="hero__accent">
                        <div class="stack">
                            <span class="eyebrow">Verified &amp; current</span>
                            <div class="row" style="align-items:flex-end;gap:24px">
                                <div>
                                    <div style="font-size:36px;font-weight:800;line-height:1">{{ $listingCount }}</div>
                                    <div class="small muted">Active listings</div>
                                </div>
                                <div>
                                    <div style="font-size:36px;font-weight:800;line-height:1">{{ $businessCount }}</div>
                                    <div class="small muted">Verified businesses</div>
                                </div>
                            </div>
                            <p class="small muted">Every public listing is submitted by a business or organisation and checked by our moderation team.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="categories">
                <div class="section-head">
                    <div><span class="eyebrow">Quick access</span><h2>Browse by category</h2></div>
                </div>
                <div class="row">
                    @forelse ($categories as $category)
                        <a class="chip" href="{{ route('public.explore', ['category' => $category->slug]) }}">{{ $category->name }}</a>
                    @empty
                        <p class="muted">Categories are being prepared.</p>
                    @endforelse
                </div>
            </section>

            @if ($featured->isNotEmpty())
                <section>
                    <div class="section-head">
                        <div><span class="eyebrow">Selected for you</span><h2>Featured</h2></div>
                        <a class="small" href="{{ route('public.explore') }}">See all →</a>
                    </div>
                    <div class="grid grid--cards">
                        @foreach ($featured as $listing)
                            <x-listing.card :listing="$listing" />
                        @endforeach
                    </div>
                </section>
            @endif

            <section>
                <div class="section-head">
                    <div><span class="eyebrow">Fresh on Plexha</span><h2>Latest offers &amp; opportunities</h2></div>
                    <a class="small" href="{{ route('public.explore') }}">Explore everything →</a>
                </div>
                @if ($recent->isNotEmpty())
                    <div class="grid grid--cards">
                        @foreach ($recent as $listing)
                            <x-listing.card :listing="$listing" />
                        @endforeach
                    </div>
                @else
                    <x-ui.empty title="No listings published yet" description="Approved offers and opportunities will appear here as soon as they are reviewed." />
                @endif
            </section>
        </div>
    </div>
</x-layout.app>
