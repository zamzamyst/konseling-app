@props(['title'])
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
<body class="min-h-screen lg:flex">
    <aside class="flex flex-col justify-between gap-10 bg-primary p-8 text-text-on-primary lg:min-h-screen lg:w-[51.67%] lg:p-16">
        <x-brand size="lg" />
        <div class="flex max-w-[600px] flex-col gap-4">
            <p class="text-3xl font-bold leading-tight lg:text-[40px] lg:leading-[48px]">Ruang aman untuk bercerita.</p>
            <p class="text-base leading-6 opacity-95">Daftar sesi konseling dengan jadwal yang pasti, dan pantau hasilnya dalam satu tempat.</p>
        </div>
        <p class="hidden text-xs opacity-80 lg:block">© 2026 Layanan Konseling Telkom University</p>
    </aside>
    <main class="flex flex-1 items-center justify-center px-4 py-12">
        <div class="w-full max-w-[420px]">{{ $slot }}</div>
    </main>
</body>
</html>
