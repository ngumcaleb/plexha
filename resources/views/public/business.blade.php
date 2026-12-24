<x-layout.app :title="$business->name" :description="\Illuminate\Support\Str::limit($business->description ?: 'Discover offers and opportunities from '.$business->name.' in Buea.', 160)" :ogImage="$business->cover_path ? asset('storage/'.$business->cover_path) : null">
    <div class="public-three-column public-three-column--business">
        <aside class="public-social-sidebar public-social-sidebar--left">
            <section class="public-sidebar-panel public-business-profile-card">
                @if ($business->logo_path)
                    <img class="public-business-profile-card__logo" src="{{ asset('storage/'.$business->logo_path) }}" alt="{{ $business->name }}">
                @else
                    <span class="public-business-profile-card__logo public-business-profile-card__logo--fallback">{{ strtoupper(substr($business->name, 0, 2)) }}</span>
                @endif
                <h2>{{ $business->name }}</h2>
                <span class="public-business-verified"><span aria-hidden="true">✓</span> Verified business</span>
                <p>{{ $business->category?->name ?? 'Local business' }}</p>
                <a href="#business-listings">View active listings</a>
            </section>
            <section class="public-sidebar-panel public-side-nav-panel">
                <h2>Business page</h2>
                <a class="public-side-nav-item is-active" href="#business-listings"><span class="public-side-nav-item__icon">▤</span>Listings</a>
                <a class="public-side-nav-item" href="#business-about"><span class="public-side-nav-item__icon">i</span>About</a>
                <a class="public-side-nav-item" href="{{ route('public.explore', ['category' => $business->category?->slug]) }}"><span class="public-side-nav-item__icon">⌕</span>More in {{ $business->category?->name ?? 'Buea' }}</a>
            </section>
        </aside>

        <main class="public-social-feed">
            <section class="public-business-cover">
                @if ($business->cover_path)
                    <img src="{{ asset('storage/'.$business->cover_path) }}" alt="{{ $business->name }} cover image">
                @else
                    <div class="public-business-cover__fallback" aria-hidden="true"></div>
                @endif
            </section>

            <section class="public-business-heading">
                @if ($business->logo_path)
                    <img class="public-business-heading__logo" src="{{ asset('storage/'.$business->logo_path) }}" alt="">
                @else
                    <span class="public-business-heading__logo public-business-heading__logo--fallback">{{ strtoupper(substr($business->name, 0, 2)) }}</span>
                @endif
                <div class="public-business-heading__identity">
                    <div class="public-business-heading__badges"><span class="public-business-verified"><span aria-hidden="true">✓</span> Verified</span>@if ($business->category)<span class="public-business-category">{{ $business->category->name }}</span>@endif</div>
                    <h1>{{ $business->name }}</h1>
                    <p>{{ $business->location_text ?: ($business->address ?: 'Buea, Cameroon') }}</p>
                </div>
                <span class="public-business-heading__count">{{ $listings->total() }} active {{ \Illuminate\Support\Str::plural('listing', $listings->total()) }}</span>
            </section>

            <section class="public-sidebar-panel public-business-about-mobile" id="business-about">
                <h2>About {{ $business->name }}</h2>
                <p>{{ $business->description ?: 'A verified local business in Buea.' }}</p>
            </section>

            <section class="public-feed-section" id="business-listings" aria-labelledby="business-listings-title">
                <div class="public-feed-section__heading"><div><h2 id="business-listings-title">Active listings</h2><p>Offers and opportunities currently available.</p></div></div>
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
                        <div><h2>No active listings yet</h2><p>New offers and opportunities will appear here when published.</p></div>
                    </section>
                @endif
            </section>
        </main>

        <aside class="public-social-sidebar public-social-sidebar--right">
            <section class="public-sidebar-panel public-business-about" id="business-about-desktop">
                <div class="public-sidebar-panel__heading"><h2>About this business</h2></div>
                <p class="public-business-about__description">{{ $business->description ?: 'A verified local business in Buea.' }}</p>
                <div class="public-business-contact-list">
                    @if ($business->location_text || $business->address)
                        <div><span class="public-business-contact-list__icon">⌖</span><span><small>Location</small><strong>{{ $business->location_text ?: $business->address }}</strong></span></div>
                    @endif
                    @if ($business->phone)
                        <a href="tel:{{ $business->phone }}"><span class="public-business-contact-list__icon">☎</span><span><small>Phone</small><strong>{{ $business->phone }}</strong></span></a>
                    @endif
                    @if ($business->email)
                        <a href="mailto:{{ $business->email }}"><span class="public-business-contact-list__icon">@</span><span><small>Email</small><strong>{{ $business->email }}</strong></span></a>
                    @endif
                    @if ($business->website)
                        <a href="{{ $business->website }}" rel="noopener noreferrer nofollow" target="_blank"><span class="public-business-contact-list__icon">↗</span><span><small>Website</small><strong>Visit website</strong></span></a>
                    @endif
                    @foreach ($business->social_links ?? [] as $platform => $link)
                        @if ($link)<a href="{{ $link }}" rel="noopener noreferrer nofollow" target="_blank"><span class="public-business-contact-list__icon">↗</span><span><small>{{ ucfirst($platform) }}</small><strong>View profile</strong></span></a>@endif
                    @endforeach
                </div>
            </section>
            <section class="public-sidebar-panel public-trust-panel">
                <span class="public-trust-panel__mark" aria-hidden="true">✓</span>
                <h2>Verified on Plexha</h2>
                <p>This business has been reviewed by the Plexha team.</p>
            </section>
        </aside>
    </div>
</x-layout.app>
