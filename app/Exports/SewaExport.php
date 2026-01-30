<?php

namespace App\Exports;

use App\Models\Sewa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon; // Import Carbon untuk manipulasi tanggal

class SewaExport implements FromCollection, WithHeadings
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
        $query = Sewa::with(['penghuni', 'kamar']);

        // Terapkan filter tanggal jika disediakan
        // Kita akan filter berdasarkan tanggal_mulai_sewa
        if ($this->startDate && $this->endDate) {
            $query->whereBetween('tanggal_mulai_sewa', [$this->startDate, $this->endDate]);
        } elseif ($this->startDate) {
            $query->where('tanggal_mulai_sewa', '>=', $this->startDate);
        } elseif ($this->endDate) {
            $query->where('tanggal_mulai_sewa', '<=', $this->endDate);
        }

        return $query->get()->map(function ($sewa) {
            return [
                'ID Sewa' => $sewa->id_sewa,
                'Nama Penghuni' => $sewa->penghuni->nama ?? 'N/A',
                'Nomor Kamar' => $sewa->kamar->nomor_kamar ?? 'N/A',
                'Tipe Kamar' => $sewa->kamar->tipe_kamar ?? 'N/A',
                'Harga Sewa Kamar' => $sewa->kamar->harga_sewa ?? 'N/A',
                'Tanggal Mulai Sewa' => $sewa->tanggal_mulai_sewa->format('d/m/Y'),
                'Tanggal Akhir Sewa' => $sewa->tanggal_akhir_sewa ? $sewa->tanggal_akhir_sewa->format('d/m/Y') : 'Belum Berakhir',
                'Status Sewa' => $sewa->status, // Menggunakan status sewa yang baru ditambahkan
                'Status Kamar Saat Ini' => $sewa->kamar->status_ketersediaan ?? 'N/A',
                'Dibuat Pada' => $sewa->created_at->format('d/m/Y H:i:s'),
                'Dihapus Pada (Soft Delete)' => $sewa->deleted_at ? $sewa->deleted_at->format('d/m/Y H:i:s') : '',
            ];
        });
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID Sewa',
            'Nama Penghuni',
            'Nomor Kamar',
            'Tipe Kamar',
            'Harga Sewa Kamar',
            'Tanggal Mulai Sewa',
            'Tanggal Akhir Sewa',
            'Status Sewa',
            'Status Kamar Saat Ini',
            'Dibuat Pada',
            'Dihapus Pada (Soft Delete)',
        ];
    }
}
