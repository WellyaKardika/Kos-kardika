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
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran'); // Primary Key

            // Foreign Key ke tabel 'sewa'
            $table->foreignId('id_sewa')->constrained('sewa', 'id_sewa')->onDelete('cascade');

            $table->date('tanggal_pembayaran');
            $table->decimal('jumlah_pembayaran', 10, 2);
            $table->string('periode_pembayaran'); // Contoh: "Juni 2025" atau "Bulan ke-1"
            $table->enum('status_pembayaran', ['Lunas', 'Belum Lunas', 'Jatuh Tempo'])->default('Belum Lunas'); // Tambah 'Jatuh Tempo'
            
            $table->timestamps(); // created_at dan updated_at
            $table->softDeletes(); // Untuk soft delete
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};