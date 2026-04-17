<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketPembelian extends Model
{
    protected $table = 'paket_pembelian';
protected $fillable = ['user_id', 'paket_bimbel_id', 'status_verifikasi'];

public function user()
{
    return $this->belongsTo(User::class, 'user_id'); // ganti dengan model user yang kamu pakai
}

public function paketBimbel()
{
    return $this->belongsTo(PaketBimbel::class, 'paket_bimbel_id');
}

}
