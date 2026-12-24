<x-layout.app title="Discover Buea" description="Find local discounts, businesses, opportunities and events in Buea, Cameroon.">
    @php
        $categoryIcons = [
            'student-discounts' => '%',
            'food-and-cafes' => '☕',
            'fashion-and-retail' => '✳',
            'tech-and-gadgets' => '⌘',
            'health-and-wellness' => '✚',
            'internships' => '↗',
            'jobs' => '▤',
            'scholarships' => '✦',
            'courses-and-training' => '◇',
            'workshops' => '⚒',
            'competitions' => '☆',
            'community-events' => '◷',
        ];
        $featuredIds = $featured->modelKeys();
        $fresh = $recent->reject(fn ($listing) => in_array($listing->id, $featuredIds, true));
    @endphp

    <div class="discovery-home">
        <div class="discovery-home__inner">
            @if (session('status'))
                <div class="alert alert--success">{{ session('status') }}</div>
            @endif

            <section class="discovery-hero" aria-labelledby="discovery-home-title">
                <div class="discovery-hero__copy">
                    <p class="discovery-eyebrow"><span aria-hidden="true"></span> Your Buea discovery guide</p>
                    <h1 id="discovery-home-title">Make the most<br class="desktop-break"> of <span>Buea.</span></h1>
                    <p class="discovery-hero__description">Find good local spots, student deals and your next opportunity — all in one place.</p>

                    <form class="discovery-search" action="{{ route('public.explore') }}" method="GET" role="search">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>
                        <label class="sr-only" for="home-search">Search Plexha</label>
                        <input id="home-search" type="search" name="q" placeholder="Coffee, internships, discounts…" autocomplete="off">
                        <button type="submit" aria-label="Search"><span>Search</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></button>
                    </form>

                    <div class="discovery-hero__trust">
                        <span class="discovery-hero__trust-mark" aria-hidden="true">✓</span>
                        <span>{{ $listingCount ? number_format($listingCount).' live finds around Buea' : 'Local listings, reviewed before they go live' }}</span>
                    </div>
                </div>

                <div class="discovery-hero-art" aria-hidden="true">
                    <div class="discovery-hero-art__sun"></div>
                    <div class="discovery-hero-art__orbit discovery-hero-art__orbit--one"></div>
                    <div class="discovery-hero-art__orbit discovery-hero-art__orbit--two"></div>
                    <div class="discovery-hero-art__pin"><svg viewBox="0 0 24 24"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2.2"/></svg></div>
                    <div class="discovery-hero-art__label"><span>YOUR CITY</span><strong>BUEA<br>CAMEROON</strong><i>Good things are close.</i></div>
                    <span class="discovery-hero-art__spark discovery-hero-art__spark--one">✦</span>
                    <span class="discovery-hero-art__spark discovery-hero-art__spark--two">✳</span>
                    <span class="discovery-hero-art__dot discovery-hero-art__dot--one"></span>
                    <span class="discovery-hero-art__dot discovery-hero-art__dot--two"></span>
                </div>
            </section>

            <nav class="discovery-type-rail" aria-label="Browse listing types">
                <a class="is-active" href="{{ route('public.explore') }}">Everything</a>
                <a href="{{ route('public.explore', ['type' => 'offer']) }}"><span class="discovery-type-dot discovery-type-dot--offer"></span>Deals &amp; offers</a>
                <a href="{{ route('public.explore', ['type' => 'opportunity']) }}"><span class="discovery-type-dot discovery-type-dot--opportunity"></span>Opportunities</a>
                <a href="{{ route('public.explore', ['type' => 'event']) }}"><span class="discovery-type-dot discovery-type-dot--event"></span>Things to do</a>
            </nav>

            <section class="discovery-section" id="categories" aria-labelledby="discovery-categories-title">
                <div class="discovery-section__heading">
                    <div><span class="discovery-section__eyebrow">A little bit of everything</span><h2 id="discovery-categories-title">What are you looking for?</h2></div>
                    <a href="{{ route('public.explore') }}">See all <span aria-hidden="true">→</span></a>
                </div>
                @if ($categories->isNotEmpty())
                    <div class="discovery-category-rail">
                        @foreach ($categories->take(10) as $category)
                            <a class="discovery-category" href="{{ route('public.explore', ['category' => $category->slug]) }}">
                                <span class="discovery-category__icon discovery-category__icon--{{ $loop->iteration % 5 }}" aria-hidden="true">{{ $categoryIcons[$category->slug] ?? '✧' }}</span>
                                <span>{{ $category->name }}</span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="discovery-inline-note">Local categories are being prepared. Check back soon.</p>
                @endif
            </section>

            @if ($featured->isNotEmpty())
                <section class="discovery-section" aria-labelledby="discovery-featured-title">
                    <div class="discovery-section__heading">
                        <div><span class="discovery-section__eyebrow">Picked around town</span><h2 id="discovery-featured-title">Worth a closer look</h2></div>
                        <a href="{{ route('public.explore') }}">See all <span aria-hidden="true">→</span></a>
                    </div>
                    <div class="discovery-listing-rail">
                        @foreach ($featured as $listing)
                            <x-listing.card :listing="$listing" />
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($fresh->isNotEmpty())
                <section class="discovery-section" aria-labelledby="discovery-latest-title">
                    <div class="discovery-section__heading">
                        <div><span class="discovery-section__eyebrow">Just added</span><h2 id="discovery-latest-title">Fresh from Buea</h2></div>
                        <a href="{{ route('public.explore', ['sort' => 'recent']) }}">Explore all <span aria-hidden="true">→</span></a>
                    </div>
                    <div class="discovery-listing-grid">
                        @foreach ($fresh as $listing)
                            <x-listing.card :listing="$listing" />
                        @endforeach
                    </div>
                </section>
            @elseif ($featured->isEmpty())
                <section class="discovery-empty-state">
                    <div class="discovery-empty-state__icon" aria-hidden="true"><span>✦</span><span>↗</span><span>％</span></div>
                    <div>
                        <span class="discovery-section__eyebrow">Your local feed starts here</span>
                        <h2>New finds are on the way.</h2>
                        <p>Explore a category now. New offers and opportunities appear here after they have been reviewed.</p>
                        <a href="{{ route('public.explore') }}" class="discovery-text-link">Explore Buea <span aria-hidden="true">→</span></a>
                    </div>
                </section>
            @endif

            @unless (auth()->check() && auth()->user()->role->value === 'student')
                <section class="discovery-business-invite">
                    <div class="discovery-business-invite__mark" aria-hidden="true">P.</div>
                    <div><span>For Buea businesses</span><h2>Put your next offer on the map.</h2><p>Reach students and locals looking for places, deals and opportunities.</p></div>
                    <a href="{{ route('business.register') }}">Get started <span aria-hidden="true">→</span></a>
                </section>
            @endunless
        </div>
    </div>
</x-layout.app>
