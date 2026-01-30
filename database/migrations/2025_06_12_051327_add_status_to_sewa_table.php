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
        Schema::table('sewa', function (Blueprint $table) {
            // Tambahkan kolom 'status' dengan ENUM dan nilai default 'Sedang Berjalan'
            $table->enum('status', ['Sedang Berjalan', 'Selesai'])->default('Sedang Berjalan')->after('tanggal_akhir_sewa');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sewa', function (Blueprint $table) {
            // Hapus kolom jika migrasi di-rollback
            $table->dropColumn('status');
        });
    }
};