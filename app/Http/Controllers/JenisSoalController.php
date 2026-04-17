<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JenisSoal;

class JenisSoalController extends Controller
{

public function index()
{
    $jenisSoalList = JenisSoal::all();
    return view('admin-banksoal', compact('jenisSoalList'));
}

public function store(Request $request)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'kategori' => 'required|in:TWK,TIU,TKP,Full',
        'ambang_batas' => 'required|integer|min:0',
    ]);

    JenisSoal::create([
        'nama' => $request->nama,
        'kategori' => $request->kategori,
        'ambang_batas' => $request->ambang_batas,
    ]);

    return redirect()->route('banksoal.index')->with('success', 'Jenis soal berhasil ditambahkan!');
}

}
