<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kamar; // Import model Kamar
use Illuminate\Support\Str; // Import Str facade untuk slug
use Illuminate\Support\Facades\DB; // Untuk DB raw query jika diperlukan

class FrontendController extends Controller
{
    public function index()
    {
        // Mengambil data kamar yang statusnya 'Tersedia'
        // dan mengelompokkannya berdasarkan tipe kamar untuk mendapatkan ketersediaan per tipe.
        $roomTypesAvailability = Kamar::select('tipe_kamar')
            ->selectRaw('COUNT(CASE WHEN status_ketersediaan = "Tersedia" THEN 1 ELSE NULL END) as availability')
            ->groupBy('tipe_kamar')
            ->get();

        // Siapkan data untuk front-end (JavaScript)
        $roomsDataForFrontend = $roomTypesAvailability->map(function($roomType) {
            $description = '';
            $longDescription = '';
            $size = '';
            $facilities = [];
            $image = ''; // Variabel untuk URL gambar
            $price = '';

            // Tentukan harga, deskripsi, fasilitas, dan gambar berdasarkan tipe kamar
            switch ($roomType->tipe_kamar) {
                case 'Tipe A':
                    $price = 'Rp 1.000.000/bulan';
                    $shortDescription = 'Kamar nyaman dengan AC, kamar mandi dalam, dan perabotan lengkap.';
                    $longDescription = 'Nikmati kenyamanan maksimal di kamar Tipe A kami yang dilengkapi dengan pendingin ruangan (AC), kamar mandi pribadi di dalam, dan perabotan modern seperti kasur nyaman, lemari pakaian, dan meja belajar. Ukuran kamar yang luas memastikan Anda memiliki ruang gerak yang cukup untuk beraktivitas. Sangat cocok untuk mahasiswa atau pekerja profesional yang mencari privasi dan kenyamanan.';
                    $size = '4x5 meter';
                    $facilities = ['AC', 'Kamar Mandi Dalam', 'Kasur', 'Lemari', 'Meja Belajar'];
                    $image = asset('img/tipe-a-kamar.jpg'); 
                    break;
                case 'Tipe B':
                    $price = 'Rp 750.000/bulan';
                    $shortDescription = 'Kamar ekonomis tanpa AC, kamar mandi dalam.';
                    $longDescription = 'Kamar Tipe B adalah pilihan ekonomis yang tetap mengutamakan kenyamanan. Meskipun tanpa AC, kamar ini dirancang agar tetap sejuk dengan ventilasi yang baik. Kamar mandi bersih dan terawat . Dilengkapi dengan kasur, lemari, dan meja, kamar ini ideal bagi Anda yang mencari tempat tinggal terjangkau dan fungsional di Jimbaran.';
                    $size = '3x3 meter';
                    $facilities = ['Kamar Mandi Luar', 'Kasur', 'Lemari', 'Meja Belajar'];
                    $image = asset('img/tipe-b-kamar.jpeg'); 
                    break;
                default:
                    $price = 'Harga Negosiasi';
                    $shortDescription = 'Kamar dengan fasilitas standar.';
                    $longDescription = 'Kamar dengan fasilitas standar yang bersih dan nyaman.';
                    $size = 'Ukuran bervariasi';
                    $facilities = ['Kasur'];
                    $image = asset('img/default-kamar.jpg'); 
                    break;
            }

            return [
                'id' => Str::slug($roomType->tipe_kamar),
                'type' => $roomType->tipe_kamar,
                'availability' => $roomType->availability,
                'price' => $price,
                'shortDescription' => $shortDescription,
                'longDescription' => $longDescription,
                'size' => $size,
                'facilities' => $facilities,
                'image' => $image, // Menggunakan URL gambar yang sudah diatur
            ];
        });

        return view('beranda', [
            'roomsData' => $roomsDataForFrontend,
        ]);
    }
}
