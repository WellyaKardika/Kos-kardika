<?php

namespace App\Observers;

use App\Models\Sewa;
use App\Models\Pembayaran;
use Filament\Notifications\Notification;

class SewaObserver
{
    /**
     * Handle the Sewa "creating" event.
     * Logika ini dijalankan SEBELUM record Sewa disimpan ke database untuk pertama kali.
     * Ini tempat terbaik untuk mengatur nilai default seperti status awal.
     *
     * @param  \App\Models\Sewa  $sewa
     * @return void
     */
    public function creating(Sewa $sewa): void
    {
        // Set status sewa menjadi 'Sedang Berjalan' hanya jika belum diatur secara eksplisit
        if (!$sewa->status) {
            $sewa->status = 'Sedang Berjalan';
        }
    }

    /**
     * Handle the Sewa "created" event.
     * Logika ini akan dijalankan setiap kali record Sewa baru selesai dibuat dan disimpan.
     * Sekarang hanya berfokus pada status kamar.
     *
     * @param  \App\Models\Sewa  $sewa
     * @return void
     */
    public function created(Sewa $sewa): void
    {
        // --- Logika untuk mengubah status kamar ---
        $kamar = $sewa->kamar;

        if ($kamar->status_ketersediaan === 'Tersedia') {
            $kamar->status_ketersediaan = 'Terisi';
            $kamar->save();

            Notification::make()
                ->title('Kamar ' . $kamar->nomor_kamar . ' berhasil diubah menjadi Terisi.')
                ->success()
                ->send();
        } else {
            Notification::make()
                ->title('Peringatan: Kamar ' . $kamar->nomor_kamar . ' sudah tidak Tersedia. Status tidak diubah.')
                ->warning()
                ->send();
        }
    }

    /**
     * Handle the Sewa "updated" event.
     *
     * @param  \App\Models\Sewa  $sewa
     * @return void
     */
    public function updated(Sewa $sewa): void
    {
        // ... (Tidak ada perubahan spesifik di sini terkait diskusi terakhir)
    }

    /**
     * Handle the Sewa "deleted" event.
     * Saat record Sewa di-soft delete, semua Pembayaran yang terkait juga akan di-soft delete.
     * Status kamar tidak diubah di sini, karena sudah ditangani oleh aksi "Tandai Selesai" atau logika lain.
     *
     * @param  \App\Models\Sewa  $sewa
     * @return void
     */
    public function deleted(Sewa $sewa): void
    {
        // Menghapus (soft delete) semua pembayaran yang terkait dengan sewa ini
        $sewa->pembayaran()->delete(); // <--- BARIS INI YANG MEMASTIKAN PEMBAYARAN TERKAIT IKUT TERHAPUS

        // Logika perubahan status kamar di sini telah dihilangkan/dikomentari
        // sesuai diskusi sebelumnya, karena diserahkan ke aksi "Tandai Selesai".

        Notification::make()
            ->title('Sewa berhasil dihapus.')
            ->body('Semua pembayaran terkait juga telah dihapus.')
            ->success()
            ->send();
    }

    /**
     * Handle the Sewa "restored" event.
     * Mengubah status kamar menjadi 'Terisi' kembali saat sewa dipulihkan.
     * Dan set status sewa menjadi 'Sedang Berjalan'.
     *
     * @param  \App\Models\Sewa  $sewa
     * @return void
     */
    public function restored(Sewa $sewa): void
    {
        if ($sewa->kamar) {
            $sewa->kamar->status_ketersediaan = 'Terisi';
            $sewa->kamar->save();
            Notification::make()
                ->title('Sewa dipulihkan dan kamar ' . $sewa->kamar->nomor_kamar . ' diubah menjadi Terisi.')
                ->success()
                ->send();
        }
        // Set status sewa menjadi 'Sedang Berjalan' saat dipulihkan
        $sewa->status = 'Sedang Berjalan';
        $sewa->saveQuietly();
    }

    /**
     * Handle the Sewa "force deleted" event.
     *
     * @param  \App\Models\Sewa  $sewa
     * @return void
     */
    public function forceDeleted(Sewa $sewa): void
    {
        // Jika Anda ingin menghapus pembayaran secara permanen saat sewa di-force delete,
        // tambahkan $sewa->pembayaran()->forceDelete(); di sini
    }
}
