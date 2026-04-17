<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PaketPembelian;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 👤 Form Registrasi
    public function showRegister()
    {
        return view('register'); // resources/views/register.blade.php
    }

    // ✅ Proses Registrasi
    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users_razaka,email',
            'telepon' => 'required|numeric|digits_between:12,13',
            'password' => [
                'required',
                'min:6',
                'regex:/[a-zA-Z]/', // harus ada huruf
                'regex:/[0-9]/',     // harus ada angka
            ],
        ]);

        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    // 🔐 Form Login
    public function showLogin()
    {
        return view('login'); // resources/views/login.blade.php
    }

    // ✅ Proses Login
    public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $email = $request->email;
    $password = $request->password;

    // 👑 Cek admin login
    if ($email === 'admin@razaka.academy' && $password === 'adm1234') {
        session(['role' => 'admin']);
        return redirect('/admin-dash');
    }

    // 🔍 Cek user peserta
    $user = User::where('email', $email)->first();

    if ($user && Hash::check($password, $user->password)) {
        Auth::login($user);
        session(['role' => 'peserta']);

        // Cek status verifikasi dari tabel paket_pembelian
        $pembelian = PaketPembelian::where('user_id', $user->id)
            ->latest()
            ->first();

        if ($pembelian && $pembelian->status_verifikasi === 'valid') {
            return redirect('/dash-peserta'); // jika sudah tervalidasi
        } else {
            return redirect('/dash-akun'); // jika belum valid / menunggu / tidak valid / tidak punya pembelian
        }
    }

    // ❌ Gagal login
    return back()->withErrors([
        'login' => 'Email atau password salah.',
    ]);
}

}
