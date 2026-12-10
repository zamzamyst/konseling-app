{{-- Figma: Admin / Beranda (11:683) --}}
<x-layouts.app title="Beranda" role="admin" active="beranda">
    <x-page-header :title="'Halo, '.strtok(auth()->user()->nama, ' ')" subtitle="Berikut hal yang perlu Anda tindak lanjuti hari ini." />

    <div class="grid gap-5 lg:grid-cols-2">
        <x-card tone="dark" class="flex flex-col gap-5">
            <h2 class="flex items-center gap-2 text-sm font-medium text-text-on-primary/75"><x-icon name="file-check" class="size-[18px]" />Laporan menunggu ditinjau</h2>
            <p class="flex items-baseline gap-3"><span data-count="{{ $menunggu }}" class="text-[64px] leading-[.85] font-bold tracking-tighter tabular-nums">{{ $menunggu }}</span><small class="text-sm text-text-on-primary/75">laporan</small></p>
            <p class="text-[13px] leading-relaxed text-text-on-primary/75">
                @if ($tinggi > 0)<span class="mr-1 rounded-full bg-white/15 px-2 py-0.5 font-semibold text-text-on-primary">{{ $tinggi }} berurgensi tinggi</span>@else Tidak ada yang berurgensi tinggi. @endif
                @if ($tertua) Laporan tertua diajukan {{ \Illuminate\Support\Carbon::parse($tertua)->translatedFormat('j M Y') }}.@endif
            </p>
            <x-button variant="light" :href="route('admin.peninjauan')" arrow class="mt-auto self-start">Tinjau sekarang</x-button>
        </x-card>
        <x-card class="flex flex-col gap-5">
            <h2 class="flex items-center gap-2 text-sm font-medium text-text-secondary"><x-icon name="history" class="size-[18px] text-primary" />Menunggu perbaikan konselor</h2>
            <p class="flex items-baseline gap-3"><span data-count="{{ $revisi }}" class="text-[64px] leading-[.85] font-bold tracking-tighter tabular-nums">{{ $revisi }}</span><small class="text-sm text-text-secondary">laporan</small></p>
            <p class="text-[13px] leading-relaxed text-text-secondary">
                @if ($revisiTerakhir) Terakhir dikembalikan ke konselor pada {{ \Illuminate\Support\Carbon::parse($revisiTerakhir)->translatedFormat('j M Y') }}. @else Tidak ada laporan yang sedang direvisi. @endif
            </p>
            <x-button variant="secondary" :href="route('admin.peninjauan', ['status' => 'Revisi'])" arrow class="mt-auto self-start">Lihat laporan revisi</x-button>
        </x-card>
    </div>

    <section class="flex flex-col gap-3">
        <h2 class="text-xl font-bold tracking-tight">Laporan terbaru yang diajukan</h2>
        <x-table>
            <x-slot:head>
                <th>Mahasiswa</th><th>Konselor</th><th>Tanggal sesi</th><th>Urgensi</th><th class="text-right">Aksi</th>
            </x-slot:head>
            @forelse ($terbaru as $l)
                <tr>
                    <td><span class="flex items-center gap-3"><x-avatar :initials="$l->registrasi->mahasiswa->inisial()" size="sm" /><x-person :name="$l->registrasi->mahasiswa->nama" :meta="$l->registrasi->mahasiswa->nim" /></span></td>
                    <td>{{ $l->registrasi->slot->konselor->pengguna->nama }}</td>
                    <td>{{ $l->registrasi->slot->mulai->translatedFormat('j M Y') }}</td>
                    <td><x-urgency-badge :level="$l->tingkatUrgensi->nama" /></td>
                    <td class="text-right"><a href="{{ route('admin.peninjauan.tinjau', $l) }}" class="inline-flex h-11 items-center rounded-full bg-primary-subtle px-4 lg:h-8 lg:px-3.5 text-[13px] font-semibold text-primary transition-colors hover:bg-primary hover:text-text-on-primary">Tinjau</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-text-secondary">Tidak ada laporan yang menunggu.</td></tr>
            @endforelse
        </x-table>
    </section>
</x-layouts.app>
