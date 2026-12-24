<x-layout.admin title="Listings">
    <x-admin.page-header title="Listings" subtitle="Review submitted offers, opportunities and events." />

    <div class="tabs">
        @foreach (['pending_review' => 'Pending review', 'approved' => 'Approved', 'rejected' => 'Rejected', 'paused' => 'Paused', 'expired' => 'Expired', 'archived' => 'Archived', 'draft' => 'Drafts', 'all' => 'All'] as $key => $label)
            <a class="chip {{ $status === $key ? 'chip--active' : '' }}" href="{{ route('admin.listings.index', ['status' => $key]) }}">{{ $label }}</a>
        @endforeach
    </div>

    <x-ui.card>
        <form method="GET" class="row" style="margin-bottom:20px">
            <input type="hidden" name="status" value="{{ $status }}">
            <input class="input" style="max-width:320px" name="q" value="{{ $validated['q'] ?? '' }}" placeholder="Search title">
            <select class="select" style="max-width:180px" name="type">
                <option value="">All types</option>
                @foreach (['offer' => 'Offer', 'opportunity' => 'Opportunity', 'event' => 'Event'] as $key => $label)
                    <option value="{{ $key }}" @selected(($validated['type'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <x-ui.button type="submit" variant="secondary" size="sm">Filter</x-ui.button>
        </form>

        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Listing</th><th>Business</th><th>Type</th><th>Status</th><th>Dates</th><th></th></tr></thead>
                <tbody>
                    @forelse ($listings as $listing)
                        <tr>
                            <td><strong>{{ $listing->title }}</strong><div class="small muted">{{ $listing->category->name }}</div></td>
                            <td class="small">{{ $listing->business->name }}</td>
                            <td class="small">{{ $listing->type->label() }}</td>
                            <td><x-ui.status-badge :status="$listing->status->value" /></td>
                            <td class="small muted">{{ $listing->deadline?->format('d M Y') ?? $listing->end_date?->format('d M Y') ?? $listing->event_date?->format('d M Y') ?? '—' }}</td>
                            <td><x-ui.button :href="route('admin.listings.show', $listing)" variant="secondary" size="sm">Review</x-ui.button></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="muted">No listings in this queue.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-ui.pagination :paginator="$listings" />
    </x-ui.card>
</x-layout.admin>
