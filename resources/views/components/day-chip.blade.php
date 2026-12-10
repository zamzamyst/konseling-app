@props(['day', 'date', 'month', 'selected' => false, 'href' => '#'])
<a href="{{ $href }}" @if ($selected) aria-current="date" @endif {{ $attributes->class([
    'flex flex-1 flex-col items-center gap-0.5 rounded-lg py-3 text-xs font-medium transition-[transform,background-color] duration-200 ease-spring',
    'bg-primary text-text-on-primary shadow-primary' => $selected,
    'bg-surface/70 text-text-secondary ring-1 ring-inset ring-border hover:-translate-y-0.5 hover:bg-surface' => ! $selected,
]) }}>
    <span>{{ $day }}</span>
    <span @class(['text-2xl font-bold leading-7 tracking-tight', 'text-text' => ! $selected])>{{ $date }}</span>
    <span>{{ $month }}</span>
</a>
