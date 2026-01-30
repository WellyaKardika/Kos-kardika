<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Import SoftDeletes
use Illuminate\Database\Eloquent\Relations\HasMany; // Untuk relasi, akan kita tambahkan nanti

class Kamar extends Model
{
    use HasFactory, SoftDeletes; // Gunakan trait SoftDeletes

    protected $table = 'kamars'; // Nama tabel di database
    protected $primaryKey = 'id_kamar'; // Tentukan primary key jika bukan 'id'

    protected $fillable = [
        'nomor_kamar',
        'tipe_kamar',
        'harga_sewa',
        'status_ketersediaan',
    ];


    public function sewa(): HasMany
    {
        return $this->hasMany(Sewa::class, 'id_kamar', 'id_kamar');
    }
}