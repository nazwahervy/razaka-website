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
        Schema::create('absensi_kelas', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('paket_bimbel_id');
    $table->date('tanggal');
    $table->time('waktu_mulai');
    $table->time('waktu_selesai');
    $table->timestamps();

    $table->foreign('paket_bimbel_id')->references('id')->on('paket_bimbel')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensi_kelas');
    }
};
