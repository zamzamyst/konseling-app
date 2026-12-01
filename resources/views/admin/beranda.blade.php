{{-- Figma: Admin / Beranda (11:683) --}}
<x-layouts.app title="Beranda" role="admin" active="beranda">
    <x-page-header :title="'Selamat datang, '.strtok(auth()->user()->nama, ' ')" subtitle="Berikut hal yang perlu Anda tindak lanjuti hari ini." />

    <div class="grid gap-6 lg:grid-cols-2">
        <x-card class="flex flex-col gap-3">
            <h2 class="flex items-center gap-2 text-sm font-semibold text-text-secondary"><x-icon name="file-check" class="text-primary" />Laporan menunggu ditinjau</h2>
            <p class="text-[32px] font-bold leading-10">{{ $menunggu }} laporan</p>
            <p class="text-[13px] text-text-secondary">
                {{ $tinggi }} laporan berurgensi tinggi.@if ($tertua) Laporan tertua diajukan {{ \Illuminate\Support\Carbon::parse($tertua)->translatedFormat('j M Y') }}.@endif
            </p>
            <x-button :href="route('admin.peninjauan')" class="w-full">Tinjau Sekarang</x-button>
        </x-card>
        <x-card class="flex flex-col gap-3">
            <h2 class="flex items-center gap-2 text-sm font-semibold text-text-secondary"><x-icon name="history" class="text-warning" />Menunggu perbaikan konselor</h2>
            <p class="text-[32px] font-bold leading-10">{{ $revisi }} laporan</p>
            <p class="text-[13px] text-text-secondary">
                @if ($revisiTerakhir) Terakhir dikembalikan ke konselor pada {{ \Illuminate\Support\Carbon::parse($revisiTerakhir)->translatedFormat('j M Y') }}. @else Tidak ada laporan yang sedang direvisi. @endif
            </p>
            <x-button variant="secondary" :href="route('admin.peninjauan', ['status' => 'Revisi'])" class="w-full">Lihat Laporan Revisi</x-button>
        </x-card>
    </div>

    <section class="flex flex-col gap-3">
        <h2 class="text-base font-semibold">Laporan terbaru yang diajukan</h2>
        <x-table>
            <x-slot:head>
                <th>Mahasiswa</th><th>Konselor</th><th>Tanggal sesi</th><th>Urgensi</th><th class="text-right">Aksi</th>
            </x-slot:head>
            @forelse ($terbaru as $l)
                <tr>
                    <td><x-person :name="$l->registrasi->mahasiswa->nama" :meta="$l->registrasi->mahasiswa->nim" /></td>
                    <td>{{ $l->registrasi->slot->konselor->pengguna->nama }}</td>
                    <td>{{ $l->registrasi->slot->mulai->translatedFormat('j M Y') }}</td>
                    <td><x-urgency-badge :level="$l->tingkatUrgensi->nama" /></td>
                    <td class="text-right"><a href="{{ route('admin.peninjauan.tinjau', $l) }}" class="text-[13px] font-semibold text-primary">Tinjau</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-text-secondary">Tidak ada laporan yang menunggu.</td></tr>
            @endforelse
        </x-table>
    </section>
</x-layouts.app>
