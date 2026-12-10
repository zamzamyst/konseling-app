{{-- tone: glass (bawaan) | ivory (panel ringkasan/aksi) | dark (informasi terpenting) | solid --}}
@props(['tone' => 'glass'])
<section @if ($tone !== 'dark') data-glow @endif {{ $attributes->class([
    'rounded-lg p-6 sm:p-7',
    match ($tone) {
        'ivory' => 'glass-ivory',
        'dark' => 'panel-dark',
        'solid' => 'glass-strong',
        default => 'glass',
    },
]) }}>{{ $slot }}</section>
