<?php

namespace App\Filament\Widgets;

use App\Models\Pembayaran; // Import model Pembayaran
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend; // Import Trend library
use Flowframe\Trend\TrendValue; // Import TrendValue

class MonthlyPaymentsChart extends ChartWidget
{
    protected static ?string $heading = 'Pembayaran Lunas Setiap Bulan'; // Ubah judul agar lebih spesifik
    protected static ?int $sort = 3; // Urutan widget di dashboard

    /**
     * Mendapatkan jenis grafik yang akan digunakan.
     * Dapat berupa 'line', 'bar', 'pie', 'doughnut', 'polarArea', 'radar', atau 'bubble'.
     *
     * @return string
     */
    protected function getType(): string
    {
        return 'line'; // Kita gunakan grafik garis untuk pembayaran
    }

    /**
     * Mendapatkan data yang akan digunakan untuk menggambar grafik.
     * Data diambil dari model Pembayaran dan diagregasi per bulan,
     * hanya menyertakan pembayaran yang sudah 'Lunas'.
     *
     * @return array
     */
    protected function getData(): array
    {
        // Mengambil data pembayaran dari 12 bulan terakhir.
        // Menerapkan filter where('status_pembayaran', 'Lunas') pada query builder sebelum dilewatkan ke Trend::query().
        $data = Trend::query( // <--- PERUBAHAN DI SINI: menggunakan Trend::query()
                Pembayaran::query()->where('status_pembayaran', 'Lunas') // <--- FILTER where() diterapkan pada query builder
            )
            ->between(
                start: now()->subYear(), // Mulai dari satu tahun yang lalu
                end: now(), // Sampai tanggal dan waktu saat ini
            )
            ->perMonth() // Mengelompokkan data berdasarkan bulan
            ->sum('jumlah_pembayaran'); // Menjumlahkan kolom 'jumlah_pembayaran' per bulan

        // Mengembalikan array yang diformat sesuai kebutuhan Chart.js (yang digunakan Filament secara internal).
        return [
            'datasets' => [
                [
                    'label' => 'Total Pembayaran Lunas (Rp)', // Label untuk dataset ini
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate), // Mengambil nilai agregasi (jumlah)
                    'backgroundColor' => 'rgba(59, 130, 246, 0.2)', // Warna latar belakang area di bawah garis (transparan)
                    'borderColor' => '#3b82f6', // Warna garis (biru solid)
                    'tension' => 0.4, // Membuat garis sedikit melengkung
                    'fill' => true, // Mengisi area di bawah garis
                ],
            ],
            // Label untuk sumbu X (horizontal), yang akan menampilkan nama bulan dan tahun.
            // Contoh: "Jun 2024", "Jul 2024", dst.
            'labels' => $data->map(fn (TrendValue $value) => \Carbon\Carbon::parse($value->date)->format('M Y')),
        ];
    }
}
