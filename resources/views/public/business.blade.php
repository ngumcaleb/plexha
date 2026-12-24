<x-layout.app :title="$business->name" :description="\Illuminate\Support\Str::limit($business->description ?: 'Offers and opportunities from '.$business->name.' in Buea.', 160)" :ogImage="$business->cover_path ? asset('storage/'.$business->cover_path) : null">
    <div class="pub-wrap pub-wrap--page">
        <nav class="pub-crumbs" aria-label="Breadcrumb">
            <a href="{{ route('public.home') }}">Home</a>
            <x-icon name="chevron-right" :size="13" />
            <a href="{{ route('public.explore') }}">Explore</a>
            <x-icon name="chevron-right" :size="13" />
            <span>{{ $business->name }}</span>
        </nav>

        <section class="pub-cover {{ $business->cover_path ? '' : 'pub-cover--empty' }}">
            @if ($business->cover_path)
                <img src="{{ asset('storage/'.$business->cover_path) }}" alt="{{ $business->name }}">
            @endif
        </section>

        <header class="pub-business-head">
            @if ($business->logo_path)
                <img class="pub-business-head__logo" src="{{ asset('storage/'.$business->logo_path) }}" alt="{{ $business->name }}">
            @else
                <span class="pub-business-head__logo pub-business-head__logo--fallback" aria-hidden="true">{{ strtoupper(substr($business->name, 0, 2)) }}</span>
            @endif
            <div class="pub-business-head__info">
                <div class="pub-tags">
                    <span class="pub-verified"><x-icon name="check-circle" :size="15" /> Verified business</span>
                    @if ($business->category)<span class="pub-tag pub-tag--neutral">{{ $business->category->name }}</span>@endif
                </div>
                <h1>{{ $business->name }}</h1>
                <p>{{ $business->location_text ?: ($business->address ?: 'Buea, Cameroon') }}</p>
            </div>
            <span class="pub-business-head__count">{{ $listings->total() }} active {{ \Illuminate\Support\Str::plural('listing', $listings->total()) }}</span>
        </header>

        <div class="pub-layout">
            <section class="pub-main" id="business-listings" aria-labelledby="business-listings-title">
                <div class="pub-section__head pub-section__head--page">
                    <div>
                        <span class="pub-eyebrow">Currently available</span>
                        <h2 id="business-listings-title">Active listings</h2>
                    </div>
                </div>

                @if ($listings->isNotEmpty())
                    <div class="pub-grid">
                        @foreach ($listings as $listing)
                            <x-discovery.listing-card :listing="$listing" />
                        @endforeach
                    </div>
                    <x-ui.pagination :paginator="$listings" />
                @else
                    <div class="pub-empty">
                        <x-icon name="inbox" :size="30" />
                        <div>
                            <h2>No active listings yet</h2>
                            <p>New offers and opportunities from {{ $business->name }} will appear here when published.</p>
                        </div>
                        <a class="pub-btn pub-btn--secondary" href="{{ route('public.explore') }}">Explore the board</a>
                    </div>
                @endif
            </section>

            <aside class="pub-rail" id="business-about" aria-label="About this business">
                <section class="pub-panel">
                    <div class="pub-panel__head"><h2>About {{ $business->name }}</h2></div>
                    <p class="pub-panel__text">{{ $business->description ?: 'A verified local business in Buea.' }}</p>
                    <div class="pub-contact">
                        @if ($business->location_text || $business->address)
                            <div><x-icon name="pin" :size="16" /><span><small>Location</small><strong>{{ $business->location_text ?: $business->address }}</strong></span></div>
                        @endif
                        @if ($business->phone)
                            <a href="tel:{{ $business->phone }}"><x-icon name="phone" :size="16" /><span><small>Phone</small><strong>{{ $business->phone }}</strong></span></a>
                        @endif
                        @if ($business->email)
                            <a href="mailto:{{ $business->email }}"><x-icon name="mail" :size="16" /><span><small>Email</small><strong>{{ $business->email }}</strong></span></a>
                        @endif
                        @if ($business->website)
                            <a href="{{ $business->website }}" rel="noopener noreferrer nofollow" target="_blank"><x-icon name="globe" :size="16" /><span><small>Website</small><strong>Visit website</strong></span></a>
                        @endif
                        @foreach ($business->social_links ?? [] as $platform => $link)
                            @if ($link)
                                <a href="{{ $link }}" rel="noopener noreferrer nofollow" target="_blank"><x-icon name="arrow-up-right" :size="16" /><span><small>{{ ucfirst($platform) }}</small><strong>View profile</strong></span></a>
                            @endif
                        @endforeach
                    </div>
                </section>

                <section class="pub-panel pub-panel--small">
                    <div class="pub-panel__verify"><x-icon name="shield" :size="18" /></div>
                    <h2 class="pub-panel__title">Verified on Plexha</h2>
                    <p class="pub-panel__text">The Plexha team has reviewed this business before its listings went live.</p>
                </section>
            </aside>
        </div>
    </div>
</x-layout.app>
