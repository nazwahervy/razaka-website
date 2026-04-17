<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Soal;

class SoalController extends Controller
{
    public function index(Request $request)
{
    $jenisId = $request->query('jenis'); // ambil ID dari URL

    if (!$jenisId) {
        return redirect()->back()->with('error', 'Jenis soal tidak ditemukan.');
    }

    $soalList = Soal::where('jenis_soal_id', $jenisId)->get();

    return view('admin-buatsoal', compact('soalList'));
}

public function store(Request $request)
{
    $request->validate([
        'jenis_soal_id' => 'required|exists:jenis_soal,id',
        'pertanyaan' => 'required',
        'pilihan_a' => 'required',
        'pilihan_b' => 'required',
        'pilihan_c' => 'required',
        'pilihan_d' => 'required',
        'pilihan_e' => 'required',
        'jawaban_benar' => 'required|in:a,b,c,d,e',
        'tingkat_kesulitan' => 'required|in:Mudah,Menengah,Sulit',
        'pembahasan' => 'nullable',
    ]);

    Soal::create([
        'jenis_soal_id' => $request->jenis_soal_id,
        'pertanyaan' => $request->pertanyaan,
        'pilihan_a' => $request->pilihan_a,
        'pilihan_b' => $request->pilihan_b,
        'pilihan_c' => $request->pilihan_c,
        'pilihan_d' => $request->pilihan_d,
        'pilihan_e' => $request->pilihan_e,
        'jawaban_benar' => $request->jawaban_benar,
        'tingkat_kesulitan' => $request->tingkat_kesulitan,
        'pembahasan' => $request->pembahasan,
    ]);

    return redirect()->route('soal.index')->with('success', 'Soal berhasil ditambahkan!');
}

}
