@props(['day', 'date', 'month', 'selected' => false, 'href' => '#'])
<a href="{{ $href }}" @if ($selected) aria-current="date" @endif {{ $attributes->class([
    'flex flex-1 flex-col items-center gap-0.5 rounded-lg border py-2.5',
    'border-primary bg-primary text-text-on-primary' => $selected,
    'border-border bg-surface text-text-secondary hover:border-primary' => ! $selected,
]) }}>
    <span class="text-xs font-medium">{{ $day }}</span>
    <span @class(['text-xl font-bold leading-6', 'text-text' => ! $selected])>{{ $date }}</span>
    <span class="text-xs font-medium">{{ $month }}</span>
</a>
