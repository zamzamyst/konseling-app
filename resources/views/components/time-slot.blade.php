{{-- Komponen "Slot" di Figma; diberi nama lain agar tidak bentrok dengan $slot Blade --}}
@props(['time', 'status' => 'tersedia', 'href' => null])
@php
    $label = ['tersedia' => 'Tersedia', 'dipilih' => 'Dipilih', 'terisi' => 'Terisi'][$status];
    $tag = $status === 'terisi' || ! $href ? 'div' : 'a';
@endphp
<{{ $tag }} @if ($tag === 'a') href="{{ $href }}" @endif @if ($status === 'dipilih') aria-current="true" @endif {{ $attributes->class([
    'flex flex-1 flex-col items-center gap-0.5 rounded-md border py-3 text-center',
    'border-border-strong bg-surface hover:border-primary' => $status === 'tersedia',
    'border-2 border-primary bg-primary-subtle' => $status === 'dipilih',
    'border-dashed border-border-strong bg-surface-muted' => $status === 'terisi',
]) }}>
    <span @class([
        'text-[15px] font-semibold leading-[18px]',
        'text-text' => $status === 'tersedia',
        'text-primary' => $status === 'dipilih',
        'text-text-disabled' => $status === 'terisi',
    ])>{{ $time }}</span>
    <span @class([
        'text-xs',
        'text-success' => $status === 'tersedia',
        'text-primary' => $status === 'dipilih',
        'text-text-disabled' => $status === 'terisi',
    ])>{{ $label }}</span>
</{{ $tag }}>
