{{-- Figma: Konselor / Riwayat Laporan (10:804) --}}
@php
    $hitung = fn ($s) => $semua->filter(fn ($l) => $l->status() === $s)->count();
    $tabs = ['' => 'Semua ('.$semua->count().')'];
    foreach (['Draf', 'Diajukan', 'Revisi', 'Disetujui'] as $s) {
        $tabs[$s] = $s.' ('.$hitung($s).')';
    }
@endphp
<x-layouts.app title="Riwayat Laporan" role="konselor" active="riwayat">
    <x-page-header title="Riwayat Laporan" subtitle="Pantau status laporan yang sudah Anda buat." />

    @if ($revisi)
        <section class="flex flex-wrap items-center justify-between gap-4 rounded-lg bg-warning-subtle px-5 py-4">
            <div class="flex flex-col gap-2">
                <h2 class="flex items-center gap-2 text-[15px] font-semibold text-warning"><x-icon name="alert" class="size-[18px]" />{{ $hitung('Revisi') }} laporan perlu direvisi</h2>
                <div class="text-[13px]">
                    <p class="font-semibold">{{ $revisi->registrasi->mahasiswa->nama }} · {{ $revisi->registrasi->slot->mulai->translatedFormat('l, j M Y') }}</p>
                    <p class="text-text-secondary">Catatan admin: "{{ $revisi->catatan_revisi }}"</p>
                </div>
            </div>
            <x-button :href="route('konselor.laporan', $revisi->registrasi)">Perbaiki Laporan</x-button>
        </section>
    @endif

    <x-filter-tabs :items="$tabs" :active="$tab" route="konselor.riwayat" />

    <x-table>
        <x-slot:head>
            <th>Mahasiswa</th><th>Tanggal sesi</th><th>Kategori</th><th>Urgensi</th><th>Status</th><th>Diperbarui</th><th class="text-right">Aksi</th>
        </x-slot:head>
        @forelse ($daftar as $l)
            <tr>
                <td><x-person :name="$l->registrasi->mahasiswa->nama" :meta="$l->registrasi->mahasiswa->nim" /></td>
                <td>{{ $l->registrasi->slot->mulai->translatedFormat('j M Y') }}</td>
                <td>{{ $l->kategoriKeluhan->nama }}</td>
                <td><x-urgency-badge :level="$l->tingkatUrgensi->nama" /></td>
                <td><x-report-status :status="$l->status()" /></td>
                <td>{{ $l->updated_at->translatedFormat('j M Y') }}</td>
                <td class="text-right">
                    @if ($l->status() === 'Revisi')
                        <x-button variant="secondary" :href="route('konselor.laporan', $l->registrasi)">Perbaiki</x-button>
                    @elseif ($l->status() === 'Draf')
                        <x-button variant="secondary" :href="route('konselor.laporan', $l->registrasi)">Lanjutkan</x-button>
                    @else
                        <x-button variant="ghost" :href="route('konselor.laporan.lihat', $l->registrasi)">Lihat</x-button>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-text-secondary">Belum ada laporan pada kategori ini.</td></tr>
        @endforelse
    </x-table>
</x-layouts.app>
