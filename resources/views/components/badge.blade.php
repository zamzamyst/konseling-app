@props(['tone' => 'neutral'])
<span {{ $attributes->class([
    'inline-flex items-center gap-1.5 whitespace-nowrap rounded-full py-1 pr-2.5 pl-2 text-xs font-semibold leading-[1.3] tracking-normal',
    match ($tone) {
        'success' => 'bg-success-subtle text-success',
        'warning' => 'bg-warning-subtle text-warning',
        'info' => 'bg-info-subtle text-info',
        'primary' => 'bg-primary text-text-on-primary',
        default => 'bg-surface-muted text-text-secondary',
    },
]) }}><span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>{{ $slot }}</span>
