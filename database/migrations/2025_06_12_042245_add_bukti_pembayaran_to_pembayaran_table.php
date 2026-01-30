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
        Schema::table('pembayaran', function (Blueprint $table) {
            // Tambahkan kolom 'bukti_pembayaran' setelah 'status_pembayaran' (atau di mana saja yang Anda inginkan)
            $table->string('bukti_pembayaran')->nullable()->after('status_pembayaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            // Hapus kolom jika migrasi di-rollback
            $table->dropColumn('bukti_pembayaran');
        });
    }
};