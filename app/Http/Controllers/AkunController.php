<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class AkunController extends Controller
{
    public function updateProfil(Request $request): RedirectResponse
    {
        $request->validate([
            'nama' => 'required|string',
            'telepon' => 'required|string',
            'jenis_kelamin' => 'required|string',
        ]);

        /** @var \App\Models\User $user */ // Ganti ke UsersRazaka jika bukan pakai model default
        $user = Auth::user();

        $user->update([
            'nama' => $request->nama,
            'telepon' => $request->telepon,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:6|confirmed',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!Hash::check($request->password_lama, $user->password)) {
            return redirect()->back()->withErrors(['password_lama' => 'Password lama salah.']);
        }

        $user->update([
            'password' => Hash::make($request->password_baru),
        ]);

        return redirect()->back()->with('success', 'Password berhasil diperbarui.');
    }
}
