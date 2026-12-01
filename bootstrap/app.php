<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['peran' => \App\Http\Middleware\EnsurePeran::class]);
        // Vercel meneruskan request lewat proxy; baca X-Forwarded-Proto agar URL aset/form ikut https
        $middleware->trustProxies(at: '*');
        $middleware->redirectGuestsTo(fn () => route('masuk'));
        $middleware->redirectUsersTo(fn ($request) => route(
            ['mahasiswa' => 'mahasiswa.beranda', 'konselor' => 'konselor.jadwal', 'admin' => 'admin.beranda'][$request->user()->peran]
        ));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

// Vercel: filesystem read-only kecuali /tmp (compiled view, cache file, font dompdf)
if (getenv('VERCEL')) {
    foreach (['framework/views', 'framework/cache/data', 'logs', 'fonts'] as $dir) {
        is_dir("/tmp/storage/$dir") || mkdir("/tmp/storage/$dir", 0777, true);
    }
    $app->useStoragePath('/tmp/storage');
}

return $app;
