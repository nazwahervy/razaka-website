<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisSoal extends Model
{
    use HasFactory;
    protected $table = 'jenis_soal';
    protected $fillable = ['nama', 'kategori', 'ambang_batas'];

    public function materiKelas()
{
    return $this->belongsToMany(MateriKelas::class, 'materi_kelas_tryout');
}

}
