{{-- Baris ringkasan identitas sesi (pola dari Konselor / Formulir Laporan) --}}
@props(['items'])
<dl {{ $attributes->class('grid overflow-hidden rounded-lg border border-border bg-surface sm:grid-cols-4 sm:divide-x sm:divide-border') }}>
    @foreach ($items as $term => $value)
        <div class="flex flex-col gap-1 px-5 py-4">
            <dt class="text-xs text-text-secondary">{{ $term }}</dt>
            <dd class="text-sm font-semibold">{{ $value }}</dd>
        </div>
    @endforeach
</dl>
