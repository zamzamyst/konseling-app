{{-- Figma: Umum / Masuk Admin (6:148) --}}
<x-layouts.auth title="Masuk Admin">
    <form action="{{ route('admin.masuk.kirim') }}" method="post" class="flex flex-col gap-6">
        @csrf
        <div class="flex flex-col gap-2">
            <h1 class="text-[32px] leading-none font-bold tracking-tight">Masuk admin</h1>
            <p class="text-sm text-text-secondary">Khusus petugas admin Layanan Konseling.</p>
        </div>
        <div class="flex flex-col gap-4">
            <x-field label="Email" name="email" type="email" required autocomplete="username" :value="old('email')" placeholder="nama@telkomuniversity.ac.id" />
            <x-field label="Kata sandi" name="password" type="password" required autocomplete="current-password" />
        </div>
        <x-button type="submit" arrow class="w-full">Masuk</x-button>
        <a href="{{ route('masuk') }}" class="self-stretch border-t border-border pt-5 pb-3 text-[13px] font-semibold text-text-secondary hover:text-primary">&larr; Kembali ke halaman masuk</a>
    </form>
</x-layouts.auth>
