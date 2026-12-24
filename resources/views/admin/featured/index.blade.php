<x-layout.admin title="Featured placements">
    <x-admin.page-header title="Featured placements" subtitle="Only approved, currently active listings can be featured." />

    <x-ui.card>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Listing</th><th>Business</th><th>Type</th><th>Featured</th><th></th></tr></thead>
                <tbody>
                    @forelse ($listings as $listing)
                        <tr>
                            <td><a href="{{ route('admin.listings.show', $listing) }}" style="font-weight:600">{{ $listing->title }}</a></td>
                            <td class="small">{{ $listing->business->name }}</td>
                            <td class="small">{{ $listing->type->label() }}</td>
                            <td>@if ($listing->featured_at)<x-ui.badge variant="lime">Featured</x-ui.badge>@else <span class="muted small">No</span>@endif</td>
                            <td>
                                <form method="POST" action="{{ route('admin.featured.toggle', $listing) }}">
                                    @csrf
                                    <x-ui.button type="submit" :variant="$listing->featured_at ? 'secondary' : 'primary'" size="sm">{{ $listing->featured_at ? 'Remove' : 'Feature' }}</x-ui.button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="muted">No approved active listings available.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-ui.pagination :paginator="$listings" />
    </x-ui.card>
</x-layout.admin>
