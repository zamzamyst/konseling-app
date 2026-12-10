{{-- Figma: Mahasiswa / Hasil Konseling (19:1555) — FR-09. Tingkat urgensi tidak ditampilkan ke mahasiswa --}}
<x-layouts.app title="Hasil Konseling" role="mahasiswa" active="riwayat">
    <x-page-header title="Hasil Konseling" subtitle="Ringkasan sesi yang sudah ditinjau dan disetujui admin Layanan Konseling.">
        <x-slot:breadcrumb>
            <nav aria-label="Breadcrumb" class="mb-6 text-[13px] text-text-secondary">
                <a href="{{ route('mahasiswa.riwayat') }}" class="-my-3 inline-block py-3 leading-5 text-primary">Riwayat Konseling</a> <span class="mx-1">/</span> Hasil Konseling
            </nav>
        </x-slot:breadcrumb>
    </x-page-header>

    <x-info-strip :items="['Tanggal sesi' => $r['waktu_sesi'], 'Konselor' => $r['konselor'], 'Layanan' => $r['jenis_layanan'], 'Disetujui' => $r['tanggal_disetujui']]" />

    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_360px]">
        <x-card>
            <x-report-fields :report="$r" :internal="false" />
        </x-card>

        <x-card tone="ivory" class="flex flex-col gap-3 xl:sticky xl:top-8">
            <h2 class="text-xl font-bold tracking-tight">Dokumen hasil</h2>
            <div class="flex min-w-0 items-center gap-3 rounded-lg bg-surface/80 p-3">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-primary text-text-on-primary"><x-icon name="file-check" /></span>
                <x-person :name="'Hasil-Konseling-'.$laporan->registrasi->slot->mulai->format('d-m-Y').'.pdf'" :meta="'Dibuat '.$r['tanggal_disetujui']" />
            </div>
            <x-button :href="route('mahasiswa.hasil.pdf', $laporan)" target="_blank" class="w-full"><x-icon name="download" class="size-4" />Unduh PDF</x-button>
            <x-note tone="primary">Hasil konseling bersifat rahasia dan hanya dapat diakses oleh Anda, konselor, dan admin.</x-note>
            <x-button variant="ghost" :href="route('mahasiswa.registrasi')" class="w-full">Daftar Sesi Lanjutan</x-button>
        </x-card>
    </div>
</x-layouts.app>
