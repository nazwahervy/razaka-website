<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('materi_kelas', function (Blueprint $table) {
            $table->id();
            $table->string('judul_materi');
            $table->string('file_path'); // Menyimpan lokasi file materi (pdf, docx, dll)
            $table->text('deskripsi')->nullable();
            $table->foreignId('paket_bimbel_id')->constrained('paket_bimbel')->onDelete('cascade');
 // Relasi ke tabel paket_bimbel
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materi_kelas');
    }
};
