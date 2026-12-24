@props(['label', 'name', 'type' => 'text', 'value' => null, 'required' => false, 'placeholder' => null, 'help' => null, 'options' => null])

<div class="field">
    <label class="label" for="{{ $name }}">{{ $label }} @if ($required)<span style="color:var(--error)">*</span>@endif</label>
    @if ($type === 'textarea')
        <textarea class="textarea" id="{{ $name }}" name="{{ $name }}" placeholder="{{ $placeholder }}" @required($required)>{{ old($name, $value) }}</textarea>
    @elseif ($type === 'select')
        <select class="select" id="{{ $name }}" name="{{ $name }}" @required($required)>
            <option value="">Choose…</option>
            @foreach ($options ?? [] as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected(old($name, $value) == $optionValue)>{{ $optionLabel }}</option>
            @endforeach
        </select>
    @else
        <input class="input" type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}" @required($required)>
    @endif
    @error($name)<span class="error-text">{{ $message }}</span>@elseif ($help)<span class="small muted">{{ $help }}</span>@endif
</div>
