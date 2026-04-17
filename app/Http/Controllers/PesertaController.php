<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\User;

class PesertaController extends Controller
{
    public function showQr($id)
{
    $user = User::findOrFail($id);

    $dataQR = 'ABSENSI|RAZAKA|' . $user->id . '|' . $user->nama;

    return view('qr', [
        'user' => $user,
        'qrcode' => QrCode::size(220)->generate($dataQR)
    ]);
}
}
