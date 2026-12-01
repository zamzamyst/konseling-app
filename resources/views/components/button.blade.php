@props(['variant' => 'primary', 'href' => null, 'type' => 'button', 'disabled' => false])
@php
    $variant = $disabled ? 'disabled' : $variant;
    $classes = 'inline-flex items-center justify-center gap-2 rounded-md px-5 py-3 text-sm font-semibold leading-[17px] transition-colors '.match ($variant) {
        'primary' => 'bg-primary text-text-on-primary hover:bg-primary-hover',
        'secondary' => 'border border-primary bg-surface text-primary hover:bg-primary-subtle',
        'ghost' => 'border border-border-strong bg-surface text-text-secondary hover:bg-surface-muted',
        'disabled' => 'cursor-not-allowed bg-surface-muted text-text-disabled',
    };
@endphp
@if ($href && ! $disabled)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" @disabled($disabled) {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
