<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaketBimbel;
use App\Models\User;
use App\Models\AbsensiKelas;
use App\Models\AbsensiDetail;


class AbsensiController extends Controller
{
    public function index($paket_id)
{
    $paket = PaketBimbel::findOrFail($paket_id);

    $users = User::whereHas('paketPembelian', function ($q) use ($paket_id) {
        $q->where('paket_bimbel_id', $paket_id)
            ->where('status_verifikasi', 'valid');
    })->get();

    $absensiList = AbsensiKelas::withCount([
        'detail as hadir_count' => fn($q) => $q->where('status', 'hadir'),
        'detail as izin_count' => fn($q) => $q->where('status', 'izin'),
        'detail as sakit_count' => fn($q) => $q->where('status', 'sakit'),
        'detail as alfa_count' => fn($q) => $q->where('status', 'alfa'),
    ])
    ->where('paket_bimbel_id', $paket_id)
    ->orderBy('tanggal', 'desc')
    ->get();

    return view('admin-tambahabsensi', compact('paket', 'users', 'absensiList'));
}



public function store(Request $request)
{
    // 1. Simpan sesi absensi
    $absensi = AbsensiKelas::create([
        'paket_bimbel_id' => $request->paket_bimbel_id,
        'tanggal' => $request->tanggal,
        'waktu_mulai' => $request->waktu_mulai,
        'waktu_selesai' => $request->waktu_selesai
    ]);

    // 2. Simpan kehadiran manual (jika diisi)
    if ($request->has('kehadiran')) {
        foreach ($request->kehadiran as $userId => $status) {
            AbsensiDetail::create([
                'absensi_kelas_id' => $absensi->id,
                'user_id' => $userId,
                'status' => $status
            ]);
        }
    }

    return redirect()->back()->with('success', 'Absensi berhasil ditambahkan.');
}

public function scanQR(Request $request)
{
    $data = $request->input('data'); // ABSENSI-RAZAKA-1-Berliana
    $absensiId = $request->input('absensi_kelas_id');

    if (!$data || !$absensiId) {
        return response()->json(['message' => 'Data tidak lengkap.'], 400);
    }

    // Pecah QR jadi bagian: ABSENSI-RAZAKA-{user_id}-{nama}
    $parts = explode('|', $data);

    if (count($parts) < 4 || $parts[0] !== 'ABSENSI' || $parts[1] !== 'RAZAKA') {
        return response()->json(['message' => 'Format QR tidak dikenali.'], 400);
    }

    $userId = $parts[2];

    // Validasi user dan absensi
    $user = User::find($userId);
    if (!$user) {
        return response()->json(['message' => 'User tidak ditemukan.'], 404);
    }

    if (!AbsensiKelas::find($absensiId)) {
        return response()->json(['message' => 'Sesi absensi tidak ditemukan.'], 404);
    }

    // Cek apakah sudah absen
    $cek = AbsensiDetail::where('absensi_kelas_id', $absensiId)
        ->where('user_id', $userId)
        ->first();

    if ($cek) {
        return response()->json(['message' => 'Peserta sudah absen.'], 409);
    }

    AbsensiDetail::create([
        'absensi_kelas_id' => $absensiId,
        'user_id' => $userId,
        'status' => 'hadir'
    ]);

    return response()->json(['message' => 'Absensi berhasil dicatat, '. $user->nama . ' hadir.']);
}

}


