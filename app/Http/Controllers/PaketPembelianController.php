<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\PaketPembelian;
use Illuminate\Support\Facades\Auth;

class PaketPembelianController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user(); // Gunakan facade

        $pembelian = PaketPembelian::create([
            'user_id' => $user->id,
            'paket_bimbel_id' => $request->paket_id,
            'status_verifikasi' => 'menunggu',
        ]);

        $pesan = "Halo Admin, saya *{$user->nama}* telah melakukan pendaftaran paket bimbel *{$request->paket_nama}*. Mohon verifikasi ya!";
        $url = "https://wa.me/6282268588587?text=" . urlencode($pesan);

        return redirect($url);
    }

    public function validasiIndex()
{
    $pembelian = PaketPembelian::with(['user', 'paketBimbel'])->get(); // Eager load relasi
    return view('admin-validasi', compact('pembelian'));
}
public function updateStatus(Request $request, $id)
{
    $pembelian = PaketPembelian::findOrFail($id);
    $pembelian->status_verifikasi = $request->status;
    $pembelian->save();

    return back()->with('success', 'Status berhasil diperbarui');
}

}
