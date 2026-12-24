@props(['type' => 'success', 'message' => null])

@if ($message || $slot->isNotEmpty())
    <div class="alert alert--{{ $type }}" role="alert">
        {{ $message ?? $slot }}
    </div>
@endif
