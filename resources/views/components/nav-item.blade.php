@props(['href', 'icon', 'active' => false])
<a href="{{ $href }}" @if ($active) aria-current="page" @endif {{ $attributes->class([
    'group flex h-11 shrink-0 items-center gap-3 rounded-full px-4 text-sm transition-[transform,background-color,color,box-shadow] duration-200 ease-spring active:scale-[.97]',
    'bg-primary font-semibold text-text-on-primary shadow-primary' => $active,
    'text-text-secondary hover:bg-surface/70 hover:text-text' => ! $active,
]) }}>
    <x-icon :name="$icon" class="size-[18px] transition-transform duration-300 group-hover:scale-110" />
    {{ $slot }}
</a>
