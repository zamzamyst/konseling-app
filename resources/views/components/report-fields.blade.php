{{-- Isi laporan SOAP versi baca saja. $internal=false menyembunyikan tingkat urgensi (untuk mahasiswa) --}}
@props(['report', 'internal' => true])
<div class="flex flex-col gap-5">
    <dl class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach (array_filter([
            'Tanggal laporan' => $report['tanggal_laporan'],
            'Jenis layanan' => $report['jenis_layanan'],
            'Kategori keluhan' => $report['kategori_keluhan'],
            'Tingkat urgensi' => $internal ? $report['tingkat_urgensi'] : null,
        ]) as $term => $value)
            <div class="flex flex-col gap-2">
                <dt class="text-[13px] font-semibold leading-4">{{ $term }}</dt>
                <dd class="text-sm">
                    @if ($term === 'Tingkat urgensi')
                        <x-urgency-badge :level="$value" />
                    @else
                        {{ $value }}
                    @endif
                </dd>
            </div>
        @endforeach
    </dl>
    @foreach ([
        'Keluhan utama' => ['keluhan_utama', 'Subjective'],
        'Hasil observasi' => ['hasil_observasi', 'Objective'],
        'Rencana tindak lanjut' => ['rencana_tindak_lanjut', 'Plan'],
    ] as $label => [$key, $soap])
        <section class="flex flex-col gap-2">
            <h3 class="text-[13px] font-semibold leading-4">{{ $label }} <span class="font-normal text-text-secondary">· {{ $soap }}</span></h3>
            <p class="rounded-md bg-surface-muted px-3 py-3 text-sm leading-[21px]">{{ $report[$key] ?: '—' }}</p>
        </section>
    @endforeach
</div>
