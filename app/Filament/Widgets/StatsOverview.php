<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Sewa; // Import model Sewa
use App\Models\Pembayaran; // Import model Pembayaran
use App\Models\Kamar; // Import model Kamar

class StatsOverview extends BaseWidget
{
    // Mengatur urutan widget di dashboard. Angka yang lebih kecil akan tampil lebih dulu.
    // Kita ingin ini muncul paling atas, jadi kita beri sort 1.
    protected static ?int $sort = 1;

    /**
     * Mendapatkan daftar statistik untuk ditampilkan.
     *
     * @return array
     */
    protected function getStats(): array
    {
        // Hitung jumlah total penyewaan dari tabel 'sewa'
        $totalSewa = Sewa::count();

        // Hitung total jumlah pembayaran yang statusnya 'Lunas'
        // Jika ingin total semua pembayaran (termasuk yang belum lunas), ubah query-nya
        $totalPembayaranLunas = Pembayaran::where('status_pembayaran', 'Lunas')->sum('jumlah_pembayaran');

        // Hitung jumlah kamar yang status ketersediaannya 'Tersedia'
        $kamarTersedia = Kamar::where('status_ketersediaan', 'Tersedia')->count();

        // Mengembalikan array dari objek Stat, yang akan ditampilkan sebagai kartu
        return [
            Stat::make('Jumlah Penyewaan', $totalSewa)
                ->description('Total seluruh transaksi sewa') // Deskripsi di bawah judul
                ->descriptionIcon('heroicon-o-document-duplicate') // Icon untuk deskripsi
                ->color('success'), // Warna kartu
            Stat::make('Total Transaksi (Lunas)', 'Rp ' . number_format($totalPembayaranLunas, 0, ',', '.')) // Format mata uang Rupiah
                ->description('Total pembayaran yang sudah lunas')
                ->descriptionIcon('heroicon-o-currency-dollar')
                ->color('info'), // Warna kartu
            Stat::make('Kamar Tersedia', $kamarTersedia . ' unit')
                ->description('Jumlah kamar yang siap disewa')
                ->descriptionIcon('heroicon-o-building-library')
                ->color('warning'), // Warna kartu
        ];
    }
}
