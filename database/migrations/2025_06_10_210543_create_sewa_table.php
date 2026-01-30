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
        Schema::create('sewa', function (Blueprint $table) {
            $table->id('id_sewa'); // Primary Key

            // Foreign Key ke tabel 'penghuni'
            // Menggunakan foreignId() dan constrained() adalah cara modern Laravel
            $table->foreignId('id_penghuni')->constrained('penghuni', 'id_penghuni')->onDelete('cascade');

            // Foreign Key ke tabel 'kamars'
            $table->foreignId('id_kamar')->constrained('kamars', 'id_kamar')->onDelete('cascade');

            $table->date('tanggal_mulai_sewa');
            $table->date('tanggal_akhir_sewa')->nullable(); // Bisa null jika sewa masih berjalan

            $table->timestamps(); // created_at dan updated_at
            $table->softDeletes(); // Untuk soft delete
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sewa');
    }
};