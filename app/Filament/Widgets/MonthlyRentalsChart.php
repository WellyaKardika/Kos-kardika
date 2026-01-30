<?php

namespace App\Filament\Widgets;

use App\Models\Sewa; // Import model Sewa
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend; // Import Trend library
use Flowframe\Trend\TrendValue; // Import TrendValue

class MonthlyRentalsChart extends ChartWidget
{
    // Judul yang akan ditampilkan di atas grafik pada dashboard Filament.
    protected static ?string $heading = 'Penyewaan Setiap Bulan';

    // Urutan widget di dashboard. Angka yang lebih kecil akan tampil lebih dulu.
    // Diberi sort 2 agar tampil setelah StatsOverview.
    protected static ?int $sort = 2;

    /**
     * Mendapatkan jenis grafik yang akan digunakan.
     * Dapat berupa 'line', 'bar', 'pie', 'doughnut', 'polarArea', 'radar', atau 'bubble'.
     *
     * @return string
     */
    protected function getType(): string
    {
        return 'bar'; // Menggunakan grafik batang untuk penyewaan
    }

    /**
     * Mendapatkan data yang akan digunakan untuk menggambar grafik.
     * Data diambil dari model Sewa dan diagregasi per bulan.
     *
     * @return array
     */
    protected function getData(): array
    {
        // Menggunakan Flowframe\Trend untuk mengambil data tren dari model Sewa.
        // Data diambil untuk periode 12 bulan terakhir.
        $data = Trend::model(Sewa::class)
            ->between(
                start: now()->subYear(), // Memulai pengambilan data dari satu tahun yang lalu
                end: now(), // Hingga tanggal dan waktu saat ini
            )
            ->perMonth() // Mengagregasi data per bulan
            ->count(); // Menghitung jumlah record (sewa) untuk setiap bulan

        // Mengembalikan array yang diformat sesuai kebutuhan Chart.js (yang digunakan Filament secara internal).
        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Sewa', // Label untuk dataset ini, akan muncul di legenda grafik
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate), // Mengambil nilai agregasi (jumlah sewa) dari setiap bulan
                    'backgroundColor' => '#22c55e', // Warna latar belakang batang grafik (hijau solid)
                    'borderColor' => '#16a34a', // Warna border batang grafik
                    'borderWidth' => 1, // Lebar border batang
                ],
            ],
            // Label untuk sumbu X (horizontal), yang akan menampilkan nama bulan dan tahun.
            // Contoh: "Jun 2024", "Jul 2024", dst.
            'labels' => $data->map(fn (TrendValue $value) => \Carbon\Carbon::parse($value->date)->format('M Y')),
        ];
    }
}
