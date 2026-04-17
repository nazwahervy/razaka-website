<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaketTryoutController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'paket_bimbel_id' => 'required|exists:paket_bimbel,id',
            'jenis_soal_id' => 'required|exists:jenis_soal,id',
        ]);

        // Simpan atau logika lain di sini
    }
}
