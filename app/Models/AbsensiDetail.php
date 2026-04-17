<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbsensiDetail extends Model
{
    protected $table = 'absensi_detail'; // ⬅️ Tambahkan baris ini

    protected $fillable = ['absensi_kelas_id', 'user_id', 'status'];

    public function absensiKelas()
    {
        return $this->belongsTo(AbsensiKelas::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}