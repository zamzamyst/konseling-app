{{-- tone: light (bawaan) | dark (primary) | glass (di atas panel gelap) --}}
@props(['initials', 'size' => 'md', 'tone' => 'light'])
<span {{ $attributes->class([
    'inline-flex shrink-0 items-center justify-center rounded-full font-semibold',
    'size-10 text-[13px]' => $size === 'md',
    'size-8 text-xs' => $size === 'sm',
    match ($tone) {
        'dark' => 'bg-linear-135 from-primary to-primary-hover text-text-on-primary',
        'glass' => 'bg-white/15 text-text-on-primary ring-1 ring-white/30',
        default => 'bg-primary-subtle text-primary ring-1 ring-white',
    },
]) }}>{{ $initials }}</span>
