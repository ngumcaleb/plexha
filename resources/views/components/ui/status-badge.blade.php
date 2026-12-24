@props(['status'])

@php
$variant = match ((string) $status) {
    'approved', 'verified', 'active', 'reviewed', 'actioned' => 'success',
    'pending', 'pending_review', 'draft' => 'warning',
    'rejected', 'suspended', 'deactivated', 'dismissed' => 'error',
    'expired', 'archived', 'paused' => 'neutral',
    default => 'cobalt',
};
$label = \Illuminate\Support\Str::headline(str_replace('_', ' ', (string) $status));
@endphp

<x-ui.badge :variant="$variant">{{ $label }}</x-ui.badge>
