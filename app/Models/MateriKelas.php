<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MateriKelas extends Model
{
    use HasFactory;

    protected $fillable = ['judul_materi', 'file_path', 'deskripsi', 'paket_bimbel_id'];

    public function paketBimbel()
    {
        return $this->belongsTo(PaketBimbel::class);
    }
    public function tryouts()
{
    return $this->belongsToMany(JenisSoal::class, 'materi_kelas_tryout');
}

}
