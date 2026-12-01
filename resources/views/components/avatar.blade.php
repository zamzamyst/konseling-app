@props(['initials', 'size' => 'md'])
<span {{ $attributes->class([
    'inline-flex shrink-0 items-center justify-center rounded-full bg-primary-subtle font-semibold text-primary',
    'size-10 text-[13px]' => $size === 'md',
    'size-8 text-xs' => $size === 'sm',
]) }}>{{ $initials }}</span>
