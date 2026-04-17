<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Soal;
use App\Models\JenisSoal;
use App\Models\HasilTryout;
use Illuminate\Support\Facades\Auth;


class TryoutController extends Controller
{
    public function mulaiTryout($id)
    {
        $tryout = JenisSoal::findOrFail($id);
        $soalList = Soal::where('jenis_soal_id', $id)->get();

        return view('tryout-mulai', compact('soalList', 'tryout'));
    }

    public function selesaiTryout(Request $request)
{
    $user = auth::user();
    $jawaban = $request->input('jawaban');
    $jenisSoalId = $request->input('jenis_soal_id');

    $soalList = Soal::where('jenis_soal_id', $jenisSoalId)->get();

    $benar = 0;
    $salah = 0;
    $kosong = 0;

    foreach ($soalList as $soal) {
        $jawabanUser = $jawaban[$soal->id] ?? null;

        if (!$jawabanUser) {
            $kosong++;
        } elseif ($jawabanUser == $soal->jawaban_benar) {
            $benar++;
        } else {
            $salah++;
        }
    }

    $skor = $benar * 5;

    // Simpan ke database
    $hasil = HasilTryout::create([
        'user_id' => $user->id,
        'jenis_soal_id' => $jenisSoalId,
        'jumlah_benar' => $benar,
        'jumlah_salah' => $salah,
        'jumlah_kosong' => $kosong,
        'skor' => $skor,
    ]);

    // Return response JSON untuk popup
    return response()->json([
        'skor' => $skor,
        'benar' => $benar,
        'salah' => $salah,
        'kosong' => $kosong,
        'nama_user' => $user->nama,
        'judul_tryout' => JenisSoal::find($jenisSoalId)->nama,
    ]);
}
}