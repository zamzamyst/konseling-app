{{-- Figma: Konselor / Lihat Laporan (19:1694) — laporan Diajukan/Disetujui, baca saja (FR-15) --}}
<x-layouts.app title="Lihat Laporan" role="konselor" active="riwayat">
    <x-page-header title="Laporan Hasil Konseling" subtitle="Laporan yang sudah diajukan tidak dapat diubah kecuali dikembalikan admin untuk revisi.">
        <x-slot:breadcrumb>
            <nav aria-label="Breadcrumb" class="mb-6 text-[13px] text-text-secondary">
                <a href="{{ route('konselor.riwayat') }}" class="-my-3 inline-block py-3 leading-5 text-primary">Riwayat Laporan</a> <span class="mx-1">/</span> Lihat Laporan
            </nav>
        </x-slot:breadcrumb>
        <x-report-status :status="$r['status']" class="self-end" />
    </x-page-header>

    <x-info-strip :items="['Mahasiswa' => $r['mahasiswa'], 'NIM' => $r['nim'], 'Waktu sesi' => $r['waktu_sesi'], 'Jenis sesi' => 'Onsite']" />

    <x-card>
        <x-report-fields :report="$r" />
    </x-card>

    @if ($r['status'] === 'Disetujui')
        <x-note tone="success">Disetujui admin pada {{ $r['tanggal_disetujui'] }}. PDF hasil konseling sudah tersedia untuk mahasiswa.</x-note>
    @else
        <x-note tone="info">Laporan sedang menunggu ditinjau admin.</x-note>
    @endif
</x-layouts.app>
