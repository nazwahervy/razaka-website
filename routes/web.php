<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaketBimbelController;
use App\Http\Controllers\MateriKelasController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\PaketPembelianController;
use App\Http\Controllers\JenisSoalController;
use App\Http\Controllers\SoalController;
use App\Http\Controllers\PaketTryoutController;
use App\Http\Controllers\TryoutController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\PesertaController;



Route::get('/', function () {
    return view('dashboard');
});

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/admin-dash', function () {
    return view('admin-dash'); // ganti dengan nama file Blade-mu
});

Route::get('/dash-akun', function () {
    return view('dash-akun'); // ganti dengan nama file Blade-mu
});

Route::get('/dash-peserta', [MateriKelasController::class, 'berandaPeserta'])->name('peserta.dash');


Route::get('/cpns', function () {
    return view('cpns'); // ganti dengan nama file Blade-mu
});

Route::get('/admin-kelas', [PaketBimbelController::class, 'index']);

Route::post('/paket-bimbel/store', [PaketBimbelController::class, 'store'])->name('paket.store');

Route::get('/admin-tambahmateri/{id}', [MateriKelasController::class, 'create'])->name('materi.create');

Route::post('/admin/materi', [MateriKelasController::class, 'store'])->name('materi.store');

Route::get('/akun-peserta', function () {
    return view('akun-peserta'); // ganti dengan nama file Blade-mu
});

Route::post('/akun/update-profil', [AkunController::class, 'updateProfil'])->name('akun.update.profil');
Route::post('/akun/update-password', [AkunController::class, 'updatePassword'])->name('akun.update.password');

Route::get('/admin-materikelas/{id}', [MateriKelasController::class, 'index'])->name('materi.index');

Route::get('/admin-materikelas/{id}/edit', [MateriKelasController::class, 'edit'])->name('materi.edit');

Route::delete('/admin-materikelas/{id}', [MateriKelasController::class, 'destroy'])->name('materi.destroy');

Route::get('/dash-akun', [PaketBimbelController::class, 'indexPeserta'])->name('dash.akun');

// Halaman CPNS/PPPK/POLRI sesuai id paket (pakai ID)
Route::get('/cpns/{id}', [PaketBimbelController::class, 'show'])->name('paket.detail');

Route::post('/paket-pembelian', [PaketPembelianController::class, 'store'])->name('paketpembelian.store');

Route::get('/admin-validasi', [PaketPembelianController::class, 'validasiIndex'])->name('admin.validasi');
Route::patch('/admin-validasi/{id}', [PaketPembelianController::class, 'updateStatus'])->name('admin.validasi.update');
Route::get('/materi/{id}', function ($id) {
    $materi = \App\Models\MateriKelas::findOrFail($id);
    return view('materi', compact('materi'));
})->name('materi.show');

Route::get('/admin-banksoal', [JenisSoalController::class, 'index'])->name('banksoal.index');
Route::post('/admin-banksoal/store', [JenisSoalController::class, 'store'])->name('banksoal.store');

Route::get('/buatsoal', function () {
    return view('admin-buatsoal'); // ganti dengan nama file Blade-mu
});

Route::get('/buatsoal', [SoalController::class, 'index'])->name('soal.index');
Route::post('/buatsoal', [SoalController::class, 'store'])->name('soal.store');
Route::post('/admin/kelas/tryout', [PaketTryoutController::class, 'store'])->name('paket.tryout.store');
Route::post('/paket-tryout/tambah', [PaketTryoutController::class, 'store'])->name('pakettryout.store');
Route::post('/paket-tryout/hapus', [PaketTryoutController::class, 'destroy'])->name('paket-tryout.delete');
Route::get('/dash-peserta', [MateriKelasController::class, 'berandaPeserta'])->name('peserta.dash');
Route::get('/tryout/{id}', [TryoutController::class, 'mulaiTryout'])->name('tryout.mulai');
Route::post('/tryout/selesai', [TryoutController::class, 'selesaiTryout'])->name('tryout.selesai');
Route::get('/admin/absensi/{paket_id}', [AbsensiController::class, 'index'])->name('absensi.index');
Route::post('/admin/absensi/simpan', [AbsensiController::class, 'store'])->name('absensi.store');
Route::get('/qrcode-absensi/{id}', [PesertaController::class, 'showQr'])->name('qrcode.absensi');
Route::post('/scan-absensi', [AbsensiController::class, 'scanQR'])->name('absensi.scan');
