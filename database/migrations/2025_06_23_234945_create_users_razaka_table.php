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
        Schema::create('users_razaka', function (Blueprint $table) {
            $table->id();

            $table->string('email', 100)->unique();       // Format email & unique
            $table->string('nama', 100);                  // Required
            $table->string('telepon', 13);                // Validasi angka, 12-13 digit (validasi di controller)
            $table->string('password');                   // Min 6 karakter, mix angka & huruf (validasi di controller)

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users_razaka');
    }
};
