<x-layout.admin title="Categories">
    <x-admin.page-header title="Categories" subtitle="Manage listing categories and opportunity types." />

    <div class="stack">
        <x-ui.card>
            <h2 style="margin-bottom:16px">Add category</h2>
            <form method="POST" action="{{ route('admin.categories.store') }}" class="grid grid--3">
                @csrf
                <x-ui.field label="Name" name="name" :required="true" :value="old('name')" />
                <x-ui.field label="Applies to" name="type" type="select" :options="['offer' => 'Offers', 'opportunity' => 'Opportunities', 'event' => 'Events']" :value="old('type')" />
                <x-ui.field label="Sort order" name="sort_order" type="number" :value="old('sort_order', 0)" />
                <x-ui.field label="Description" name="description" :value="old('description')" />
                <div style="align-self:end"><x-ui.button type="submit">Create category</x-ui.button></div>
            </form>
        </x-ui.card>

        <x-ui.card>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Name</th><th>Slug</th><th>Type</th><th>Order</th><th>Active</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                                    @csrf @method('PATCH')
                                    <td><input class="input" name="name" value="{{ old('name', $category->name) }}" required></td>
                                    <td class="small muted">{{ $category->slug }}</td>
                                    <td><select class="select" name="type"><option value="">Any</option>@foreach (['offer' => 'Offers', 'opportunity' => 'Opportunities', 'event' => 'Events'] as $key => $label)<option value="{{ $key }}" @selected($category->type === $key)>{{ $label }}</option>@endforeach</select></td>
                                    <td><input class="input" style="width:80px" type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}"></td>
                                    <td><label class="row small" style="gap:6px"><input type="checkbox" name="active" value="1" @checked($category->active)> Active</label></td>
                                    <td><x-ui.button type="submit" variant="secondary" size="sm">Save</x-ui.button></td>
                                </form>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="muted">No categories yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>
    </div>
</x-layout.admin>
