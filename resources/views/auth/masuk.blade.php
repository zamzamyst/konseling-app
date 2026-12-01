{{-- Figma: Umum / Masuk (6:93) --}}
<x-layouts.auth title="Masuk">
    <form action="{{ route('masuk.sso') }}" method="get" class="flex flex-col gap-6">
        <div class="flex flex-col gap-2">
            <h1 class="text-[28px] font-bold leading-[34px]">Masuk</h1>
            <p class="text-sm text-text-secondary">Pilih peran Anda, lalu masuk dengan akun Microsoft kampus.</p>
        </div>

        {{-- Baru (belum ada di Figma): state error SSO. Pesan sengaja umum agar tidak membocorkan email mana yang terdaftar --}}
        @if ($error ?? false)
            <x-note tone="danger" role="alert" class="text-[13px]">
                <p class="font-semibold">Akun tidak dapat masuk</p>
                <p>Gunakan email &#64;student.telkomuniversity.ac.id untuk mahasiswa. Untuk konselor, pastikan email Anda sudah didaftarkan admin Layanan Konseling.</p>
            </x-note>
        @endif

        <fieldset class="flex flex-col gap-3">
            <legend class="sr-only">Peran</legend>
            @foreach ([
                ['mahasiswa', 'Mahasiswa', 'Daftar sesi konseling dan unduh hasil konseling.', 'calendar-plus', true],
                ['konselor', 'Konselor', 'Lihat jadwal sesi dan isi laporan hasil konseling.', 'clipboard-list', false],
            ] as [$value, $label, $desc, $icon, $checked])
                <label class="group flex cursor-pointer items-center gap-4 rounded-lg border border-border-strong bg-surface p-4 has-checked:border-2 has-checked:border-primary has-checked:bg-primary-subtle">
                    <span class="flex size-11 items-center justify-center rounded-md bg-surface-muted text-text-secondary group-has-checked:bg-primary group-has-checked:text-text-on-primary">
                        <x-icon :name="$icon" class="size-[22px]" />
                    </span>
                    <span class="flex flex-1 flex-col gap-1">
                        <span class="text-[15px] font-semibold group-has-checked:text-primary">{{ $label }}</span>
                        <span class="text-xs text-text-secondary">{{ $desc }}</span>
                    </span>
                    <input type="radio" name="peran" value="{{ $value }}" @checked($checked) class="size-[18px] accent-primary">
                </label>
            @endforeach
        </fieldset>

        <x-button type="submit" class="w-full">Masuk dengan akun Microsoft</x-button>

        <x-note>Gunakan email kampus (&#64;student.telkomuniversity.ac.id untuk mahasiswa). Akun konselor harus sudah didaftarkan oleh admin.</x-note>

        <p class="text-center text-[13px] text-text-secondary">
            Petugas admin? <a href="{{ route('admin.masuk') }}" class="font-semibold text-primary underline">Masuk sebagai admin</a>
        </p>
    </form>
</x-layouts.auth>
