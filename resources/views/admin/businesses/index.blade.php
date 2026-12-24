<x-layout.admin title="Businesses">
    <x-admin.page-header title="Businesses" subtitle="Verify, reject or suspend business accounts.">
        <x-ui.button href="{{ route('admin.businesses.index', ['status' => 'pending']) }}" variant="secondary" size="sm">Pending only</x-ui.button>
    </x-admin.page-header>

    <x-ui.card>
        <form method="GET" class="row" style="margin-bottom:20px">
            <input class="input" style="max-width:320px" name="q" value="{{ $validated['q'] ?? '' }}" placeholder="Search name or owner email">
            <select class="select" style="max-width:180px" name="status">
                <option value="">All statuses</option>
                @foreach (['pending', 'verified', 'rejected', 'suspended'] as $status)
                    <option value="{{ $status }}" @selected(($validated['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <x-ui.button type="submit" variant="secondary" size="sm">Filter</x-ui.button>
        </form>

        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Business</th><th>Owner</th><th>Category</th><th>Status</th><th>Submitted</th><th></th></tr></thead>
                <tbody>
                    @forelse ($businesses as $business)
                        <tr>
                            <td><strong>{{ $business->name }}</strong></td>
                            <td class="small">{{ $business->owner->name }}<br><span class="muted">{{ $business->owner->email }}</span></td>
                            <td class="small">{{ $business->category?->name ?? '—' }}</td>
                            <td><x-ui.status-badge :status="$business->verification_status->value" /></td>
                            <td class="small muted">{{ $business->created_at->format('d M Y') }}</td>
                            <td><x-ui.button :href="route('admin.businesses.show', $business)" variant="secondary" size="sm">Inspect</x-ui.button></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="muted">No businesses found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-ui.pagination :paginator="$businesses" />
    </x-ui.card>
</x-layout.admin>
