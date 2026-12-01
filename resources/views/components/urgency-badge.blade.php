@props(['level'])
<x-badge {{ $attributes }} :tone="['Rendah' => 'neutral', 'Sedang' => 'warning', 'Tinggi' => 'primary'][$level]">{{ $level }}</x-badge>
