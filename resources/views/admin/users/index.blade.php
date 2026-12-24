<x-layout.admin title="Users">
    <x-admin.page-header title="Accounts" subtitle="Search accounts and manage account status." />

    <x-ui.card>
        <form method="GET" class="row" style="margin-bottom:20px">
            <input class="input" style="max-width:280px" name="q" value="{{ $validated['q'] ?? '' }}" placeholder="Search name or email">
            <select class="select" style="max-width:160px" name="role">
                <option value="">All roles</option>
                @foreach (['student', 'business', 'admin'] as $role)
                    <option value="{{ $role }}" @selected(($validated['role'] ?? '') === $role)>{{ ucfirst($role) }}</option>
                @endforeach
            </select>
            <select class="select" style="max-width:160px" name="status">
                <option value="">All statuses</option>
                @foreach (['active', 'suspended', 'deactivated'] as $status)
                    <option value="{{ $status }}" @selected(($validated['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <x-ui.button type="submit" variant="secondary" size="sm">Filter</x-ui.button>
        </form>

        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Verified</th><th></th></tr></thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td class="small">{{ $user->email }}</td>
                            <td class="small">{{ ucfirst($user->role->value) }}</td>
                            <td><x-ui.status-badge :status="$user->status->value" /></td>
                            <td class="small">{{ $user->email_verified_at ? 'Yes' : 'No' }}</td>
                            <td>
                                @if ($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.status', $user) }}" class="row" style="gap:6px">
                                        @csrf
                                        <select class="select" style="min-width:130px" name="status">
                                            @foreach (['active', 'suspended', 'deactivated'] as $status)
                                                <option value="{{ $status }}" @selected($user->status->value === $status)>{{ ucfirst($status) }}</option>
                                            @endforeach
                                        </select>
                                        <x-ui.button type="submit" variant="secondary" size="sm">Update</x-ui.button>
                                    </form>
                                @else
                                    <span class="small muted">You</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="muted">No accounts found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-ui.pagination :paginator="$users" />
    </x-ui.card>
</x-layout.admin>
