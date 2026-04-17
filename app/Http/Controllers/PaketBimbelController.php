<?php

namespace App\Http\Controllers;

use App\Models\PaketBimbel;
use Illuminate\Http\Request;

class PaketBimbelController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'nama_paket' => 'required|in:cpns,pppk,polri,tryout_satuan',
        'nama_kelas' => 'required|string',
        'deskripsi' => 'required|string',
        'kuota_peserta' => 'required|integer',
        'harga' => 'required|integer',
    ]);

    PaketBimbel::create([
        'nama_paket' => $request->nama_paket,
        'nama_kelas' => $request->nama_kelas,
        'deskripsi' => $request->deskripsi,
        'kuota_peserta' => $request->kuota_peserta,
        'harga' => $request->harga,
    ]);

    return redirect('/admin-kelas')->with('success', 'Kelas berhasil ditambahkan!');
}

    public function index()
{
    $paketBimbel = PaketBimbel::all(); // Ambil semua data paket bimbel
    return view('admin-kelas', compact('paketBimbel'));
}

public function indexPeserta()
{
    $pakets = PaketBimbel::all(); // Ambil semua paket
    return view('dash-akun', compact('pakets'));
}

public function show($id)
{
    $paket = PaketBimbel::findOrFail($id);
    return view('cpns', compact('paket'));
}

}
