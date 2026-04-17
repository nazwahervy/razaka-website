<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MateriKelas;
use App\Models\JenisSoal;

class MateriKelasController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'judul_materi' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'file_path' => 'required|file|mimes:pdf,docx,doc,ppt,pptx,zip,rar|max:20480',
    ]);

    $path = $request->file('file_path')->store('materi', 'public');

    MateriKelas::create([
        'judul_materi' => $request->judul_materi,
        'deskripsi' => $request->deskripsi,
        'file_path' => $path,
        'paket_bimbel_id' => $request->paket_bimbel_id, // ← gunakan dari form
    ]);

    // redirect ke halaman admin-materikelas setelah simpan
    return redirect()->route('materi.index', ['id' => $request->paket_bimbel_id])
                     ->with('success', 'Materi berhasil ditambahkan!');
}


public function create($id)
{
    return view('admin-tambahmateri', ['paket_id' => $id]);
}

public function index($paketBimbelId)
{
    $materiList = MateriKelas::where('paket_bimbel_id', $paketBimbelId)->get();
    return view('admin-materikelas', [
        'materiList' => $materiList,
        'paketBimbelId' => $paketBimbelId
    ]);
}

public function edit($id)
{
    $materi = MateriKelas::findOrFail($id);
    return view('admin-editmateri', compact('materi'));
}
public function berandaPeserta()
{
    $materi = \App\Models\MateriKelas::all();
    $tryoutList = JenisSoal::all();

    return view('dash-peserta', compact('materi', 'tryoutList'));
}




}
