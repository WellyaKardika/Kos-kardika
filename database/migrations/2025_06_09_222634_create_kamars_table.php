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
        Schema::create('kamars', function (Blueprint $table) {
            $table->id('id_kamar'); // Primary Key
            $table->string('nomor_kamar')->unique(); // Nomor kamar unik
            $table->string('tipe_kamar'); // Contoh: A, B
            $table->decimal('harga_sewa', 10, 2); // Harga sewa
            $table->enum('status_ketersediaan', ['Tersedia', 'Terisi', 'Maintenance'])->default('Tersedia'); // Status
            $table->timestamps(); // created_at dan updated_at
            $table->softDeletes(); // deleted_at untuk soft delete
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kamars');
    }
};
