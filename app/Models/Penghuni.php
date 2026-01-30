<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Import SoftDeletes
use Illuminate\Database\Eloquent\Relations\HasMany; // Untuk relasi Sewa

class Penghuni extends Model
{
    use HasFactory, SoftDeletes; // Gunakan trait SoftDeletes

    protected $table = 'penghuni'; // Karena nama tabelnya 'penghuni' (singular)
    protected $primaryKey = 'id_penghuni'; // Tentukan primary key jika bukan 'id'

    protected $fillable = [
        'nama',
        'no_telepon',
        'foto_ktp',
        'tanggal_masuk',
        'tanggal_keluar',
    ];

    // Konversi kolom tanggal ke objek Carbon secara otomatis
    protected $casts = [
        'tanggal_masuk' => 'date',
        'tanggal_keluar' => 'date',
    ];

    // Relasi dengan model Sewa
    public function sewa(): HasMany
    {
        return $this->hasMany(Sewa::class, 'id_penghuni', 'id_penghuni');
    }
}