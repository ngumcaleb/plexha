<x-layout.admin title="Settings">
    <x-admin.page-header title="Platform settings" subtitle="Configurable product decisions and notification templates." />

    <div class="stack stack--lg">
        <x-ui.card>
            <h2 style="margin-bottom:16px">Product rules</h2>
            <form method="POST" action="{{ route('admin.settings.update') }}" class="stack">
                @csrf
                <div class="stack">
                    @foreach ($definitions as $key => $definition)
                        @php $current = $settings[$key] ?? $definition['default']; @endphp
                        <div class="row row--between" style="border-bottom:1px solid var(--border);padding:10px 0">
                            <label class="label" for="setting-{{ Str::slug($key) }}">{{ $definition['label'] }}</label>
                            <input type="hidden" name="settings[{{ $key }}]" value="{{ $definition['type'] === 'boolean' ? '0' : $current }}">
                            @if ($definition['type'] === 'boolean')
                                <input type="checkbox" id="setting-{{ Str::slug($key) }}" name="settings[{{ $key }}]" value="1" @checked((bool) $current)>
                            @else
                                <input class="input" style="width:100px" type="number" min="0" id="setting-{{ Str::slug($key) }}" name="settings[{{ $key }}]" value="{{ $current }}">
                            @endif
                        </div>
                    @endforeach
                </div>

                <h2 style="margin-top:16px">Notification templates</h2>
                <p class="small muted">Placeholders: <code>{business}</code>, <code>{listing}</code>, <code>{reason}</code>.</p>
                <div class="stack">
                    @forelse ($templates as $template)
                        <div class="card card--flat" style="padding:16px">
                            <div class="row row--between" style="margin-bottom:12px">
                                <strong>{{ $template->key }}</strong>
                                <label class="row small" style="gap:6px"><input type="hidden" name="templates[{{ $template->key }}][is_active]" value="0"><input type="checkbox" name="templates[{{ $template->key }}][is_active]" value="1" @checked($template->is_active)> Active</label>
                            </div>
                            <div class="grid grid--2">
                                <x-ui.field label="Title" :name="'templates['.$template->key.'][title]'" :value="$template->title" />
                                <x-ui.field label="Body" :name="'templates['.$template->key.'][body]'" :value="$template->body" />
                            </div>
                        </div>
                    @empty
                        <p class="small muted">No custom templates configured. Default messages are used.</p>
                    @endforelse
                </div>

                <div><x-ui.button type="submit">Save settings</x-ui.button></div>
            </form>
        </x-ui.card>
    </div>
</x-layout.admin>
