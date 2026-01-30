<?php

namespace App\Exports;

use App\Models\Pembayaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon; // Import Carbon untuk manipulasi tanggal

class PembayaranExport implements FromCollection, WithHeadings
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate ? Carbon::parse($startDate)->startOfDay() : null;
        $this->endDate = $endDate ? Carbon::parse($endDate)->endOfDay() : null;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $query = Pembayaran::with(['sewa.penghuni', 'sewa.kamar']);

        // Terapkan filter tanggal jika disediakan
        if ($this->startDate && $this->endDate) {
            $query->whereBetween('tanggal_pembayaran', [$this->startDate, $this->endDate]);
        } elseif ($this->startDate) {
            $query->where('tanggal_pembayaran', '>=', $this->startDate);
        } elseif ($this->endDate) {
            $query->where('tanggal_pembayaran', '<=', $this->endDate);
        }
        
        // Hanya ekspor pembayaran yang Lunas (sesuai kebutuhan dashboard Anda sebelumnya)
        $query->where('status_pembayaran', 'Lunas');

        return $query->get()->map(function ($pembayaran) {
            return [
                'ID Pembayaran' => $pembayaran->id_pembayaran,
                'Nomor Kamar' => $pembayaran->sewa->kamar->nomor_kamar ?? 'N/A',
                'Nama Penghuni' => $pembayaran->sewa->penghuni->nama ?? 'N/A',
                'Tanggal Pembayaran' => $pembayaran->tanggal_pembayaran->format('d/m/Y'),
                'Jumlah Pembayaran' => $pembayaran->jumlah_pembayaran,
                'Periode Pembayaran' => $pembayaran->periode_pembayaran,
                'Status Pembayaran' => $pembayaran->status_pembayaran,
                'Dibuat Pada' => $pembayaran->created_at->format('d/m/Y H:i:s'),
                'Bukti Pembayaran (Path)' => $pembayaran->bukti_pembayaran ? asset('storage/' . $pembayaran->bukti_pembayaran) : '',
            ];
        });
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID Pembayaran',
            'Nomor Kamar',
            'Nama Penghuni',
            'Tanggal Pembayaran',
            'Jumlah Pembayaran',
            'Periode Pembayaran',
            'Status Pembayaran',
            'Dibuat Pada',
            'Bukti Pembayaran (Path)',
        ];
    }
}
