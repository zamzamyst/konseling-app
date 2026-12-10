@props(['tone' => 'neutral', 'icon' => null])
@php
    $icon ??= ['info' => 'info', 'warning' => 'alert', 'danger' => 'alert', 'primary' => 'lock', 'success' => 'check', 'neutral' => 'info'][$tone];
@endphp
<div {{ $attributes->class([
    'flex items-start gap-3 rounded-lg px-4 py-3 text-xs leading-[1.55]',
    match ($tone) {
        'info' => 'bg-info-subtle/90 text-info',
        'warning' => 'bg-warning-subtle text-warning',
        'danger' => 'bg-danger-subtle text-danger',
        'primary' => 'bg-primary-subtle/90 text-primary',
        'success' => 'bg-success-subtle text-success',
        default => 'bg-surface/60 text-text-secondary ring-1 ring-inset ring-white',
    },
]) }}>
    <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-surface/70"><x-icon :name="$icon" class="size-3.5" /></span>
    <div class="pt-0.5 [&>p+p]:mt-0.5">{{ $slot }}</div>
</div>
