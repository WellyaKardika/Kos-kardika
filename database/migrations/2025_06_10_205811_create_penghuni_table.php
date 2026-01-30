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
        Schema::create('penghuni', function (Blueprint $table) {
            $table->id('id_penghuni'); // Primary Key
            $table->string('nama');
            $table->string('no_telepon')->nullable(); // Opsional, bisa diisi nanti
            $table->longText('foto_ktp')->nullable(); // Kita akan menyimpan path file, bukan LONGTEXT langsung
            $table->date('tanggal_masuk');
            $table->date('tanggal_keluar')->nullable(); // Penghuni bisa saja belum tahu tanggal keluar
            $table->timestamps(); // created_at dan updated_at
            $table->softDeletes(); // Untuk soft delete
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penghuni');
    }
};