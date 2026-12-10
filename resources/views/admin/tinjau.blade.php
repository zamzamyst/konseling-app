{{-- Figma: Admin / Tinjau Laporan (19:1114) — setujui atau kembalikan dengan catatan (FR-07, FR-08, FR-10) --}}
<x-layouts.app title="Tinjau Laporan" role="admin" active="peninjauan">
    <x-page-header title="Tinjau Laporan Hasil Konseling" subtitle="Periksa kelengkapan dan kejelasan laporan sebelum diteruskan ke mahasiswa.">
        <x-slot:breadcrumb>
            <nav aria-label="Breadcrumb" class="mb-6 text-[13px] text-text-secondary">
                <a href="{{ route('admin.peninjauan') }}" class="-my-3 inline-block py-3 leading-5 text-primary">Peninjauan Laporan</a> <span class="mx-1">/</span> Tinjau Laporan
            </nav>
        </x-slot:breadcrumb>
        <x-report-status :status="$r['status']" class="self-end" />
    </x-page-header>

    <x-info-strip :items="['Mahasiswa' => $r['mahasiswa'].' · '.$r['nim'], 'Konselor' => $r['konselor'], 'Waktu sesi' => $r['waktu_sesi'], 'Jenis sesi' => 'Onsite']" />

    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_360px]">
        <x-card>
            <x-report-fields :report="$r" />
        </x-card>

        <div class="flex flex-col gap-6">
            <x-card tone="ivory" class="flex flex-col gap-4">
                <h2 class="text-xl font-bold tracking-tight">Keputusan</h2>
                @if ($r['status'] === 'Diajukan')
                    <form class="flex flex-col gap-4" action="{{ route('admin.peninjauan.keputusan', $laporan) }}" method="post">
                        @csrf
                        <x-field type="textarea" label="Catatan revisi" name="catatan_revisi" rows="4" maxlength="1000" :value="old('catatan_revisi')"
                            placeholder="Tulis bagian yang perlu diperbaiki konselor"
                            hint="Wajib diisi jika laporan dikembalikan. Maks. 1.000 karakter." />
                        <x-button type="submit" name="aksi" value="setujui" class="w-full">Setujui Laporan</x-button>
                        <x-button variant="secondary" type="submit" name="aksi" value="kembalikan" class="w-full">Kembalikan untuk Revisi</x-button>
                    </form>
                    <x-note tone="info">PDF hasil konseling dibuat otomatis setelah laporan disetujui dan dapat diunduh mahasiswa.</x-note>
                @elseif ($r['status'] === 'Revisi')
                    <x-note tone="warning">Laporan sedang diperbaiki konselor. Catatan: "{{ $r['catatan_revisi'] }}"</x-note>
                @else
                    <x-note tone="success">Laporan disetujui pada {{ $r['tanggal_disetujui'] }}.</x-note>
                @endif
            </x-card>

            <x-card tone="solid" class="flex flex-col gap-4">
                <h2 class="text-sm font-medium text-text-secondary">Riwayat status</h2>
                <ol class="flex flex-col gap-4 border-l border-border-strong pl-4">
                    @foreach ($riwayat as $log)
                        <li class="flex flex-col gap-1">
                            <x-report-status :status="$log->status_sesudah" class="self-start" />
                            <span class="text-xs text-text-secondary">{{ $log->dibuat_pada->translatedFormat('j M Y, H.i') }} · {{ $log->pengguna->nama }}</span>
                        </li>
                    @endforeach
                </ol>
            </x-card>
        </div>
    </div>
</x-layouts.app>
