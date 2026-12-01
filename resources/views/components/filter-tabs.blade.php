{{-- items: [nilai => label]; dengan route+param tiap tab menjadi tautan filter (?param=nilai) --}}
@props(['items', 'active' => null, 'route' => null, 'param' => 'status', 'query' => []])
<nav aria-label="Filter" {{ $attributes->class('flex flex-wrap gap-2') }}>
    @foreach ($items as $value => $label)
        @php $isActive = (string) $value === (string) $active; @endphp
        <a href="{{ $route ? route($route, array_filter([...$query, $param => $value], fn ($v) => $v !== '' && $v !== null)) : '#' }}"
            @if ($isActive) aria-current="true" @endif @class([
            'rounded-full px-3.5 py-1.5 text-[13px]',
            'bg-primary font-semibold text-text-on-primary' => $isActive,
            'border border-border-strong bg-surface text-text-secondary hover:bg-surface-muted' => ! $isActive,
        ])>{{ $label }}</a>
    @endforeach
</nav>
