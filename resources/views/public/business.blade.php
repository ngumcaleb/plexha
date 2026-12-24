<x-layout.app :title="$business->name" :description="\Illuminate\Support\Str::limit($business->description ?: 'Discover offers and opportunities from '.$business->name.' in Buea.', 160)" :ogImage="$business->cover_path ? asset('storage/'.$business->cover_path) : null">
    <div class="page">
        <div class="container stack stack--lg">
            <x-ui.card :pad="false" style="overflow:hidden">
                @if ($business->cover_path)
                    <img src="{{ asset('storage/'.$business->cover_path) }}" alt="{{ $business->name }}" style="width:100%;height:220px;object-fit:cover">
                @else
                    <div style="height:140px;background:var(--soft-blue)"></div>
                @endif
                <div class="card--pad stack">
                    <div class="row">
                        @if ($business->logo_path)
                            <img src="{{ asset('storage/'.$business->logo_path) }}" alt="{{ $business->name }}" style="width:72px;height:72px;border-radius:16px;object-fit:cover;border:1px solid var(--border)">
                        @else
                            <div style="width:72px;height:72px;border-radius:16px;background:var(--cobalt);color:var(--white);display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:800">{{ strtoupper(substr($business->name, 0, 2)) }}</div>
                        @endif
                        <div class="stack stack--sm">
                            <div class="row"><x-ui.badge variant="success">Verified business</x-ui.badge> @if ($business->category)<x-ui.badge variant="cobalt">{{ $business->category->name }}</x-ui.badge>@endif</div>
                            <h1>{{ $business->name }}</h1>
                        </div>
                    </div>
                    @if ($business->description)<p style="max-width:700px">{{ $business->description }}</p>@endif
                    <div class="row small">
                        @if ($business->location_text || $business->address)<span class="muted">📍 {{ $business->location_text ?: $business->address }}</span>@endif
                        @if ($business->phone)<span class="muted">☎ {{ $business->phone }}</span>@endif
                        @if ($business->email)<a href="mailto:{{ $business->email }}">{{ $business->email }}</a>@endif
                        @if ($business->website)<a href="{{ $business->website }}" rel="noopener noreferrer nofollow" target="_blank">Website ↗</a>@endif
                        @foreach ($business->social_links ?? [] as $platform => $link)
                            @if ($link)<a href="{{ $link }}" rel="noopener noreferrer nofollow" target="_blank">{{ ucfirst($platform) }} ↗</a>@endif
                        @endforeach
                    </div>
                </div>
            </x-ui.card>

            <section class="stack">
                <div class="section-head">
                    <h2>Active listings</h2>
                    <span class="small muted">{{ $listings->total() }} published</span>
                </div>
                @if ($listings->isNotEmpty())
                    <div class="grid grid--cards">
                        @foreach ($listings as $listing)
                            <x-listing.card :listing="$listing" />
                        @endforeach
                    </div>
                    <x-ui.pagination :paginator="$listings" />
                @else
                    <x-ui.empty title="No active listings right now" description="Check back soon or follow this business in the Plexha app." />
                @endif
            </section>
        </div>
    </div>
</x-layout.app>
