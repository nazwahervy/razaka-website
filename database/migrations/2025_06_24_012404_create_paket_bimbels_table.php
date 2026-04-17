<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaketBimbelsTable extends Migration
{
    public function up()
    {
        Schema::create('paket_bimbel', function (Blueprint $table) {
            $table->id();
            $table->enum('nama_paket', ['cpns', 'pppk', 'polri', 'tryout_satuan']);
            $table->text('deskripsi');
            $table->integer('harga');
            $table->integer('kuota_peserta');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('paket_bimbel');
    }
}
