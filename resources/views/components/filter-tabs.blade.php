{{-- items: [nilai => label]; dengan route+param tiap tab menjadi tautan filter (?param=nilai) --}}
@props(['items', 'active' => null, 'route' => null, 'param' => 'status', 'query' => []])
<nav aria-label="Filter" {{ $attributes->class('glass flex w-fit max-w-full flex-wrap gap-1 rounded-lg p-1.5') }}>
    @foreach ($items as $value => $label)
        @php $isActive = (string) $value === (string) $active; @endphp
        <a href="{{ $route ? route($route, array_filter([...$query, $param => $value], fn ($v) => $v !== '' && $v !== null)) : '#' }}"
            @if ($isActive) aria-current="true" @endif @class([
            'inline-flex min-h-11 items-center rounded-full px-4 text-[13px] lg:min-h-9 transition-[transform,background-color,color] duration-200 ease-spring active:scale-[.97]',
            'bg-primary font-semibold text-text-on-primary shadow-primary' => $isActive,
            'text-text-secondary hover:bg-surface/80 hover:text-text' => ! $isActive,
        ])>{{ $label }}</a>
    @endforeach
</nav>
