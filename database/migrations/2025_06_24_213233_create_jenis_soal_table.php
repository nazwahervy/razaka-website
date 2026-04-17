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
        Schema::create('jenis_soal', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('kategori', ['TIU', 'TKP', 'TWK', 'Full']);
            $table->integer('ambang_batas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_soal');
    }
};
