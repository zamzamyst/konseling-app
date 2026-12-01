@props(['tone' => 'neutral', 'icon' => null])
@php
    $icon ??= ['info' => 'info', 'warning' => 'alert', 'danger' => 'alert', 'primary' => 'lock', 'success' => 'check', 'neutral' => 'info'][$tone];
@endphp
<div {{ $attributes->class([
    'flex items-start gap-2 rounded-md p-3 text-xs leading-[17.4px]',
    match ($tone) {
        'info' => 'bg-info-subtle text-info',
        'warning' => 'bg-warning-subtle text-warning',
        'danger' => 'bg-danger-subtle text-danger',
        'primary' => 'bg-primary-subtle text-primary',
        'success' => 'bg-success-subtle text-success',
        default => 'bg-surface-muted text-text-secondary',
    },
]) }}>
    <x-icon :name="$icon" class="mt-px size-4" />
    <div>{{ $slot }}</div>
</div>
