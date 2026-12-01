{{-- Figma: Mahasiswa / Beranda (8:118) --}}
<x-layouts.app title="Beranda" role="mahasiswa" active="beranda">
    <x-page-header :title="'Selamat datang, '.strtok($user->nama, ' ')" subtitle="Kelola jadwal konseling dan lihat hasilnya di sini.">
        <x-button :href="route('mahasiswa.registrasi')">Daftar Konseling</x-button>
    </x-page-header>

    <div class="grid items-start gap-6 xl:grid-cols-[1fr_360px]">
        <x-card class="flex flex-col gap-4">
            @if ($sesi)
                @php $hari = (int) now()->startOfDay()->diffInDays($sesi->slot->mulai->copy()->startOfDay()); @endphp
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-[15px] font-semibold">Sesi terdekat</h2>
                    <x-badge tone="info">Terjadwal · {{ $hari === 0 ? 'hari ini' : ($hari === 1 ? 'besok' : $hari.' hari lagi') }}</x-badge>
                </div>
                <div class="flex flex-col gap-1">
                    <p class="text-[22px] font-bold leading-[27px]">{{ $sesi->slot->mulai->translatedFormat('l, j F Y') }}</p>
                    <p class="text-sm text-text-secondary">{{ $sesi->slot->mulai->format('H.i') }}–{{ $sesi->slot->selesai->format('H.i') }} WIB · {{ $sesi->slot->lokasi }}</p>
                </div>
                <div class="flex items-center gap-3 rounded-md bg-surface-muted p-3">
                    <x-avatar :initials="$sesi->slot->konselor->pengguna->inisial()" />
                    <x-person :name="$sesi->slot->konselor->pengguna->nama" :meta="'Konselor · Layanan '.$sesi->jenisLayanan->nama" />
                </div>
                @if ($sesi->bisaDibatalkan())
                    <x-note tone="warning">Pembatalan masih bisa dilakukan sampai {{ $sesi->batasPembatalan()->translatedFormat('l, j F Y \p\u\k\u\l H.i') }} WIB (12 jam sebelum sesi).</x-note>
                @endif
                <div class="flex flex-wrap justify-end gap-3">
                    @if ($sesi->bisaDibatalkan())
                        <x-button variant="ghost" :href="route('mahasiswa.riwayat', ['batal' => $sesi->id])">Batalkan Sesi</x-button>
                    @endif
                    <x-button variant="secondary" :href="route('mahasiswa.riwayat')">Lihat Riwayat</x-button>
                </div>
            @else
                <h2 class="text-[15px] font-semibold">Sesi terdekat</h2>
                <p class="text-sm text-text-secondary">Anda belum memiliki sesi terjadwal.</p>
                <x-button :href="route('mahasiswa.registrasi')" class="self-start">Daftar Konseling</x-button>
            @endif
        </x-card>

        <div class="flex flex-col gap-6">
            <x-card class="flex flex-col gap-3">
                <h2 class="text-[15px] font-semibold">Hasil konseling terbaru</h2>
                @if ($hasil)
                    <div class="flex items-center justify-between gap-4">
                        <x-person :name="$hasil->registrasi->slot->mulai->translatedFormat('j M Y').' · '.$hasil->kategoriKeluhan->nama" :meta="$hasil->registrasi->slot->konselor->pengguna->nama" />
                        <x-badge tone="success">Tersedia</x-badge>
                    </div>
                    <x-button variant="secondary" :href="route('mahasiswa.hasil', $hasil)" class="w-full">Unduh PDF</x-button>
                @else
                    <p class="text-[13px] text-text-secondary">Belum ada hasil. Hasil tersedia setelah laporan disetujui admin.</p>
                @endif
            </x-card>

            <x-card class="flex flex-col gap-3">
                <h2 class="text-[15px] font-semibold">Alur konseling</h2>
                <ol class="flex flex-col gap-3">
                    @foreach ([
                        ['Daftar jadwal', 'Pilih konselor dan slot yang tersedia.'],
                        ['Ikuti sesi', 'Datang ke Ruang Konseling sesuai jadwal.'],
                        ['Unduh hasil', 'Hasil tersedia setelah laporan disetujui admin.'],
                    ] as $i => [$step, $desc])
                        <li class="flex gap-3">
                            <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-primary-subtle text-xs font-semibold text-primary">{{ $i + 1 }}</span>
                            <span class="flex flex-col">
                                <span class="text-[13px] font-semibold">{{ $step }}</span>
                                <span class="text-xs text-text-secondary">{{ $desc }}</span>
                            </span>
                        </li>
                    @endforeach
                </ol>
            </x-card>
        </div>
    </div>
</x-layouts.app>
