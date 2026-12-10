{{-- Figma: Admin / Kelola Konselor (11:1057) --}}
<x-layouts.app title="Kelola Konselor" role="admin" active="konselor">
    <x-page-header title="Kelola Konselor" subtitle="Daftarkan email kampus konselor agar dapat masuk sebagai konselor melalui SSO Microsoft.">
        <x-button href="#tambah-konselor">Tambah Konselor</x-button>
    </x-page-header>

    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_360px]">
        <x-table>
            <x-slot:head>
                <th>Konselor</th><th>Spesialisasi</th><th>Slot aktif</th><th>Status</th><th class="text-right">Aksi</th>
            </x-slot:head>
            @foreach ($daftar as $k)
                <tr>
                    <td><x-person :name="$k->pengguna->nama" :meta="$k->pengguna->email" /></td>
                    <td>{{ $k->spesialisasi ?: '—' }}</td>
                    <td>{{ $k->slot_aktif }}</td>
                    <td><x-badge :tone="$k->aktif ? 'success' : 'neutral'">{{ $k->aktif ? 'Aktif' : 'Nonaktif' }}</x-badge></td>
                    <td class="text-right text-[13px] font-semibold">
                        <form method="post" action="{{ route('admin.konselor.status', $k) }}" class="inline-flex items-center gap-3">
                            @csrf
                            @if ($k->aktif)
                                <a href="{{ route('admin.konselor', ['edit' => $k->id]) }}#tambah-konselor" class="-my-3 inline-block py-3 leading-5 text-primary">Ubah</a>
                                <button type="submit" class="-my-3 py-3 text-text-secondary">Nonaktifkan</button>
                            @else
                                <button type="submit" class="-my-3 inline-block py-3 leading-5 text-primary">Aktifkan</button>
                            @endif
                        </form>
                    </td>
                </tr>
            @endforeach
        </x-table>

        <x-card id="tambah-konselor" class="flex flex-col gap-4">
            <h2 class="text-xl font-bold tracking-tight">{{ $edit ? 'Ubah konselor' : 'Tambah konselor' }}</h2>
            <form method="post" action="{{ route('admin.konselor.simpan', $edit) }}" class="flex flex-col gap-4">
                @csrf
                <x-field label="Email kampus" name="email" type="email" required placeholder="nama@telkomuniversity.ac.id"
                    :value="old('email', $edit?->pengguna->email)" hint="Harus email pegawai Telkom University." />
                <x-field label="Nama lengkap" name="nama" required placeholder="Nama dan gelar" :value="old('nama', $edit?->pengguna->nama)" />
                <x-field label="Spesialisasi" name="spesialisasi" placeholder="Contoh: Pribadi, Emosional" :value="old('spesialisasi', $edit?->spesialisasi)" />
                <x-note tone="info" icon="lock">Konselor masuk lewat SSO Microsoft dengan email ini. Tidak perlu membuat kata sandi.</x-note>
                <div class="grid grid-cols-2 gap-3">
                    <x-button variant="ghost" :href="route('admin.konselor')">Batal</x-button>
                    <x-button type="submit">Simpan</x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-layouts.app>
