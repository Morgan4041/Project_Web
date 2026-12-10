<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Pengaturan;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect('/');
        }

        $user = Auth::user();

        // Otomatis logout jika akun dinonaktifkan oleh TU saat sesi masih aktif
        if ($user->status !== 'Aktif') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/')
                ->with('error', 'Sesi diakhiri karena akun Anda telah dinonaktifkan oleh Tata Usaha (TU).');
        }

        // Cek Mode Maintenance dari tabel pengaturan (hanya TU yang tetap bisa mengakses sistem)
        $maintenance = Pengaturan::ambil('mode_maintenance', 'nonaktif');
        if (strtolower($maintenance) === 'aktif' && $user->role !== 'TU') {
            abort(503, 'Sistem sedang dalam pemeliharaan (Maintenance) oleh Tata Usaha. Silakan coba beberapa saat lagi.');
        }

        if (!in_array($user->role, $roles)) {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}