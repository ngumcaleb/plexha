<x-layout.admin title="Reports">
    <x-admin.page-header title="Reports" subtitle="Review reported listings and record a decision." />

    <div class="tabs">
        @foreach (['open' => 'Open', 'reviewed' => 'Reviewed', 'actioned' => 'Actioned', 'dismissed' => 'Dismissed', 'all' => 'All'] as $key => $label)
            <a class="chip {{ $status === $key ? 'chip--active' : '' }}" href="{{ route('admin.reports.index', ['status' => $key]) }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="stack">
        @forelse ($reports as $report)
            <x-ui.card>
                <div class="stack">
                    <div class="row row--between">
                        <div class="row"><x-ui.status-badge :status="$report->status" /><strong style="text-transform:capitalize">{{ str_replace('_', ' ', $report->reason) }}</strong></div>
                        <span class="small muted">{{ $report->created_at->format('d M Y H:i') }} UTC</span>
                    </div>
                    <p class="small">
                        Subject: <strong>{{ $report->subject_type }} #{{ $report->subject_id }}</strong> ·
                        Reporter: {{ $report->reporter?->name ?? 'Public visitor' }}
                    </p>
                    @if ($report->details)<p>{{ $report->details }}</p>@endif
                    @if ($report->moderation_note)<p class="small muted">Decision note: {{ $report->moderation_note }}</p>@endif
                    @if ($report->status === 'open')
                        <form method="POST" action="{{ route('admin.reports.decision', $report) }}" class="row">
                            @csrf
                            <input class="input" style="max-width:280px" name="moderation_note" placeholder="Decision note (optional)">
                            <select class="select" style="max-width:160px" name="status" required>
                                <option value="reviewed">Reviewed</option>
                                <option value="actioned">Action taken</option>
                                <option value="dismissed">Dismiss</option>
                            </select>
                            <x-ui.button type="submit" size="sm">Save decision</x-ui.button>
                        </form>
                    @endif
                </div>
            </x-ui.card>
        @empty
            <x-ui.empty title="No reports here" description="Reports submitted from the app or public pages appear in this queue." />
        @endforelse
    </div>
    <x-ui.pagination :paginator="$reports" />
</x-layout.admin>
