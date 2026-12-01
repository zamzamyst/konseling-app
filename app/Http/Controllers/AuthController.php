<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    private const BERANDA = ['mahasiswa' => 'mahasiswa.beranda', 'konselor' => 'konselor.jadwal', 'admin' => 'admin.beranda'];

    // shortcut: SSO Microsoft belum dipasang; di local/testing atau DEMO_LOGIN=true langsung masuk sebagai akun demo. Ganti dengan Socialite (microsoft-azure).
    public function sso(Request $request)
    {
        abort_unless(app()->environment('local', 'testing') || config('app.demo_login'), 404);
        $peran = $request->query('peran') === 'konselor' ? 'konselor' : 'mahasiswa';
        $user = $peran === 'konselor'
            ? User::where('peran', 'konselor')->whereHas('konselor', fn ($q) => $q->where('aktif', true))->orderBy('id')->first()
            : User::where('nim', '1202220137')->first() ?? User::where('peran', 'mahasiswa')->orderBy('id')->first();
        if (! $user) {
            return redirect()->route('masuk.gagal');
        }
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route(self::BERANDA[$peran]);
    }

    public function admin(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required']);
        if (! Auth::attempt($data + ['peran' => 'admin'])) {
            throw ValidationException::withMessages(['email' => 'Email atau kata sandi salah.']);
        }
        $request->session()->regenerate();
        AuditLog::catat('login_admin', 'pengguna', Auth::id());

        return redirect()->intended(route('admin.beranda'));
    }

    public function keluar(Request $request)
    {
        $admin = $request->user()?->peran === 'admin';
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($admin ? 'admin.masuk' : 'masuk');
    }
}
