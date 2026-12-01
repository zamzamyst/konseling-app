@props(['href', 'icon', 'active' => false])
<a href="{{ $href }}" @if ($active) aria-current="page" @endif {{ $attributes->class([
    'flex h-10 items-center gap-3 rounded-md px-3 text-sm transition-colors',
    'bg-primary-subtle font-semibold text-primary' => $active,
    'text-text-secondary hover:bg-surface-muted' => ! $active,
]) }}>
    <x-icon :name="$icon" />
    {{ $slot }}
</a>
