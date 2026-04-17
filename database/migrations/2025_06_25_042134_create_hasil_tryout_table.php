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
        Schema::create('hasil_tryout', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users_razaka');
            $table->foreignId('jenis_soal_id')->constrained('jenis_soal');
            $table->integer('jumlah_benar');
            $table->integer('jumlah_salah');
            $table->integer('jumlah_kosong');
            $table->integer('skor');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hasil_tryout');
    }
};
