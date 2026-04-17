<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbsensiKelas extends Model
{
    protected $fillable = ['paket_bimbel_id', 'tanggal', 'waktu_mulai', 'waktu_selesai'];

    public function detail()
    {
        return $this->hasMany(AbsensiDetail::class);
    }

    public function paket()
    {
        return $this->belongsTo(PaketBimbel::class, 'paket_bimbel_id');
    }
    
}

