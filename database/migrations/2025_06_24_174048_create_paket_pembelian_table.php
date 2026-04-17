<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('paket_pembelian', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users_razaka')->onDelete('cascade');
        $table->foreignId('paket_bimbel_id')->constrained('paket_bimbel')->onDelete('cascade');
        $table->enum('status_verifikasi', ['menunggu', 'valid', 'tidak_valid'])->default('menunggu');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paket_pembelian');
    }
};
