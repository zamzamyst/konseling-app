{{-- Kerangka halaman setelah login: Top Bar + sidebar per peran (dari frame Figma) --}}
@props(['title', 'role', 'active'])
@php
    $menus = [
        'mahasiswa' => [
            'beranda' => ['Beranda', 'home', 'mahasiswa.beranda'],
            'registrasi' => ['Registrasi Konseling', 'calendar-plus', 'mahasiswa.registrasi'],
            'riwayat' => ['Riwayat Konseling', 'history', 'mahasiswa.riwayat'],
        ],
        'konselor' => [
            'jadwal' => ['Jadwal Sesi', 'calendar', 'konselor.jadwal'],
            'riwayat' => ['Riwayat Laporan', 'clipboard-list', 'konselor.riwayat'],
        ],
        'admin' => [
            'beranda' => ['Beranda', 'home', 'admin.beranda'],
            'slot' => ['Kelola Jadwal & Slot', 'calendar', 'admin.slot'],
            'konselor' => ['Kelola Konselor', 'users', 'admin.konselor'],
            'peninjauan' => ['Peninjauan Laporan', 'file-check', 'admin.peninjauan'],
            'master' => ['Master Data', 'clipboard-list', 'admin.master'],
            'audit' => ['Audit Log', 'history', 'admin.audit'],
        ],
    ];
    $user = auth()->user();
    [$userName, $userMeta, $initials] = [$user->nama, $user->keterangan(), $user->inisial()];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · Layanan Konseling Telkom University</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <header class="sticky top-0 z-40 flex h-16 items-center gap-3 bg-primary px-4 lg:px-8">
        <a href="{{ route(reset($menus[$role])[2]) }}"><x-brand /></a>
        <div class="ml-auto hidden text-right text-text-on-primary sm:block">
            <p class="text-sm font-semibold leading-[17px]">{{ $userName }}</p>
            <p class="text-xs opacity-90">{{ $userMeta }}</p>
        </div>
        <span class="ml-auto flex size-9 items-center justify-center rounded-full bg-surface text-[13px] font-bold text-primary sm:ml-0">{{ $initials }}</span>
    </header>
    <div class="lg:flex">
        <nav aria-label="Menu utama" class="flex gap-1 overflow-x-auto border-b border-border bg-surface px-4 py-2 lg:sticky lg:top-16 lg:h-[calc(100vh-4rem)] lg:w-60 lg:shrink-0 lg:flex-col lg:border-r lg:border-b-0 lg:px-4 lg:py-6">
            @foreach ($menus[$role] as $key => [$label, $icon, $routeName])
                <x-nav-item :href="route($routeName)" :icon="$icon" :active="$key === $active" class="shrink-0">{{ $label }}</x-nav-item>
            @endforeach
            <form method="post" action="{{ route('keluar') }}" class="shrink-0 lg:mt-auto">
                @csrf
                <button type="submit" class="flex h-10 w-full items-center gap-3 rounded-md px-3 text-sm text-text-secondary hover:bg-surface-muted">
                    <x-icon name="log-out" />Keluar
                </button>
            </form>
        </nav>
        <main class="flex min-w-0 flex-1 flex-col gap-6 px-4 py-8 lg:px-10">
            @if (session('status'))
                <x-note tone="success" role="status" class="text-[13px]">{{ session('status') }}</x-note>
            @endif
            @if ($errors->any())
                <x-note tone="danger" role="alert" class="text-[13px]">{{ $errors->first() }}</x-note>
            @endif
            {{ $slot }}
        </main>
    </div>
    {{ $modal ?? '' }}
</body>
</html>
