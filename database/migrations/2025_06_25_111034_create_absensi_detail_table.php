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
        Schema::create('absensi_detail', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('absensi_kelas_id');
        $table->unsignedBigInteger('user_id');
        $table->enum('status', ['hadir', 'izin', 'sakit', 'alfa']);
        $table->timestamps();

        $table->foreign('absensi_kelas_id')->references('id')->on('absensi_kelas')->onDelete('cascade');
        $table->foreign('user_id')->references('id')->on('users_razaka')->onDelete('cascade');
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensi_detail');
    }
};
