@props(['tone' => 'neutral'])
<span {{ $attributes->class([
    'inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-[3px] text-xs font-semibold',
    match ($tone) {
        'success' => 'bg-success-subtle text-success',
        'warning' => 'bg-warning-subtle text-warning',
        'info' => 'bg-info-subtle text-info',
        'primary' => 'bg-primary-subtle text-primary',
        default => 'bg-surface-muted text-text-secondary',
    },
]) }}>{{ $slot }}</span>
