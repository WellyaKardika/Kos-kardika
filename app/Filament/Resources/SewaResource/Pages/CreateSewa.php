<?php

namespace App\Filament\Resources\SewaResource\Pages;

use App\Filament\Resources\SewaResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use App\Models\Pembayaran; // Import model Pembayaran
use App\Models\Kamar; // Import model Kamar

class CreateSewa extends CreateRecord
{
    protected static string $resource = SewaResource::class;

    /**
     * Dijalankan setelah record Sewa berhasil dibuat.
     * Logika ini akan membuat entri pembayaran default.
     * Perubahan status kamar kini ditangani oleh SewaObserver.
     *
     * @return void
     */
    protected function afterCreate(): void
    {
        $sewa = $this->getRecord(); // Ambil record Sewa yang baru dibuat
        $kamar = $sewa->kamar; // Akses relasi kamar

        // --- Logika untuk membuat data pembayaran "Belum Lunas" ---
        $jumlahPembayaran = 0;
        $periodePembayaranDeskripsi = '';

        $durasiHari = null;
        if ($sewa->tanggal_mulai_sewa && $sewa->tanggal_akhir_sewa) {
            $durasiHari = $sewa->tanggal_mulai_sewa->diffInDays($sewa->tanggal_akhir_sewa);
        }

        if ($durasiHari !== null && $durasiHari < 30) {
            $jumlahPembayaran = 100000 * $durasiHari; // Rp. 100.000 per hari
            $periodePembayaranDeskripsi = "Harian ({$durasiHari} hari)";
        } else {
            if ($kamar->tipe_kamar === 'Tipe A') {
                $jumlahPembayaran = 1000000; // Rp. 1.000.000 untuk Tipe A bulanan
                $periodePembayaranDeskripsi = "Bulanan (" . $sewa->tanggal_mulai_sewa->format('F Y') . ")";
            } elseif ($kamar->tipe_kamar === 'Tipe B') {
                $jumlahPembayaran = 750000; // Rp. 750.000 untuk Tipe B bulanan
                $periodePembayaranDeskripsi = "Bulanan (" . $sewa->tanggal_mulai_sewa->format('F Y') . ")";
            } else {
                $jumlahPembayaran = $kamar->harga_sewa;
                $periodePembayaranDeskripsi = "Bulanan (Default - " . $sewa->tanggal_mulai_sewa->format('F Y') . ")";
            }
        }

        Pembayaran::create([
            'id_sewa' => $sewa->id_sewa,
            'tanggal_pembayaran' => now()->toDateString(),
            'jumlah_pembayaran' => $jumlahPembayaran,
            'periode_pembayaran' => $periodePembayaranDeskripsi,
            'status_pembayaran' => 'Belum Lunas',
        ]);

        Notification::make()
            ->title('Pembayaran "Belum Lunas" untuk sewa baru berhasil dibuat dengan harga ' . number_format($jumlahPembayaran, 0, ',', '.') . '.')
            ->success()
            ->send();
    }
}
