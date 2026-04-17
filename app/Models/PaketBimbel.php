<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketBimbel extends Model
{
    protected $table = 'paket_bimbel';

    protected $fillable = [
        'nama_paket', 'nama_kelas','deskripsi', 'harga', 'kuota_peserta'
    ];
}


