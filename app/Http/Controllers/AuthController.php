<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\AuditLog;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect('/dashboard');
        }

        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        // Mendukung input login baik dengan name="username" maupun name="email"
        $loginField = $request->has('username') ? 'username' : 'email';

        $request->validate([
            $loginField => 'required|string',
            'password'  => 'required|string',
        ]);

        $loginValue = $request->input($loginField);

        $user = User::where('username', $loginValue)
            ->orWhere('email', $loginValue)
            ->first();

        if (!$user) {
            return back()
                ->withInput($request->only($loginField))
                ->withErrors([$loginField => 'Username/Email atau password salah.'])
                ->with('error', 'Username/Email atau password salah.');
        }

        // Blokir login jika status akun bukan 'Aktif'
        if ($user->status !== 'Aktif') {
            $pesanNonaktif = 'Akun Anda berstatus Nonaktif dan tidak dapat digunakan untuk login. Silakan hubungi Tata Usaha (TU).';

            return back()
                ->withInput($request->only($loginField))
                ->withErrors([$loginField => $pesanNonaktif])
                ->with('error', $pesanNonaktif);
        }

        if (Auth::attempt(['id_user' => $user->id_user, 'password' => $request->password])) {
            $request->session()->regenerate();

            AuditLog::create([
                'id_user'    => $user->id_user,
                'aksi'       => 'Login Sistem',
                'nama_tabel' => 'users',
                'id_record'  => $user->id_user,
                'keterangan' => 'Login berhasil sebagai ' . $user->role,
                'ip_address' => $request->ip(),
                'waktu'      => now(),
            ]);

            return redirect()->intended('/dashboard');
        }

        return back()
            ->withInput($request->only($loginField))
            ->withErrors([$loginField => 'Username/Email atau password salah.'])
            ->with('error', 'Username/Email atau password salah.');
    }

    public function editPassword()
    {
        return view('ubah-password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:6|confirmed|different:current_password',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required'         => 'Password baru wajib diisi.',
            'password.min'              => 'Password baru minimal terdiri dari 6 karakter.',
            'password.confirmed'        => 'Konfirmasi ulang password baru tidak cocok.',
            'password.different'        => 'Password baru tidak boleh sama dengan password saat ini.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password saat ini yang Anda masukkan salah.',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        AuditLog::create([
            'id_user'    => $user->id_user,
            'aksi'       => 'Mengubah Password Akun',
            'nama_tabel' => 'users',
            'id_record'  => $user->id_user,
            'ip_address' => $request->ip(),
            'waktu'      => now(),
        ]);

        return back()->with('success', 'Password akun berhasil diperbarui! Gunakan password baru saat login berikutnya.');
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            AuditLog::create([
                'id_user'    => Auth::id(),
                'aksi'       => 'Logout Sistem',
                'nama_tabel' => 'users',
                'id_record'  => Auth::id(),
                'ip_address' => $request->ip(),
                'waktu'      => now(),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
