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
        Schema::create('paket_bimbel_tryout', function (Blueprint $table) {
    $table->id();
    $table->foreignId('paket_bimbel_id')->constrained('paket_bimbel')->onDelete('cascade');
    $table->foreignId('jenis_soal_id')->constrained('jenis_soal')->onDelete('cascade');
    $table->timestamps();
});
    }

    public function down()
    {
        Schema::dropIfExists('paket_bimbel_tryout');
    }
};
