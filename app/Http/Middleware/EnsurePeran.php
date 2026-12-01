<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Hak akses per peran (FR-01, NFR-01): /mahasiswa, /konselor, /admin hanya untuk peran masing-masing
class EnsurePeran
{
    public function handle(Request $request, Closure $next, string $peran): Response
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->route($peran === 'admin' ? 'admin.masuk' : 'masuk');
        }
        abort_unless($user->peran === $peran, 403);

        return $next($request);
    }
}
