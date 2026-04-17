<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilTryout extends Model
{
    protected $table = 'hasil_tryout';

    protected $fillable = [
        'user_id',
        'jenis_soal_id',
        'jumlah_benar',
        'jumlah_salah',
        'jumlah_kosong',
        'skor'
    ];
}
