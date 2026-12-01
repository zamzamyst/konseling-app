{{-- Status laporan (master status_laporan): Draf → Diajukan → Revisi/Disetujui --}}
@props(['status'])
<x-badge {{ $attributes }} :tone="['Draf' => 'neutral', 'Diajukan' => 'info', 'Revisi' => 'warning', 'Disetujui' => 'success'][$status]">{{ $status }}</x-badge>
