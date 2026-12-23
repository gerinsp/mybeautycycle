<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\CollectionPoint;
use App\Models\ContentSection;
use App\Models\PackagingType;
use App\Models\PartnerType;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            'hero' => ['title' => 'Skincare habis. Kemasan lanjut.', 'description' => 'Temukan cara mengumpulkan botol, jar, dan tube kosong dari rutinitas skincare kamu. Mulai dari satu kemasan yang bisa kamu pilah hari ini.', 'image' => 'kemasan-skincare.webp', 'cta_label' => 'Cari titik pengumpulan'],
            'about' => ['title' => 'Umur kemasan bisa lebih panjang.', 'description' => 'My Beauty Cycle adalah konsep layanan pengumpulan kemasan skincare, makeup, dan body care. Kami menghubungkan pengguna dengan kampus, salon, komunitas, brand, dan mitra pengolah agar kemasan kosong bisa disalurkan sesuai jenisnya.'],
            'guide' => ['title' => 'Cara mengembalikan kemasan', 'description' => 'Cek ketentuan di titik pengumpulan pilihanmu sebelum membawa kemasan.'],
            'step-1' => ['title' => 'Pilah', 'description' => 'Pisahkan botol kaca, wadah plastik, dan tube. Cek apakah lokasi tujuan menerima jenis kemasanmu.'],
            'step-2' => ['title' => 'Siapkan', 'description' => 'Kosongkan, bersihkan, dan keringkan kemasan. Lepas tutup atau pompa jika ketentuan lokasi memintanya.'],
            'step-3' => ['title' => 'Serahkan', 'description' => 'Bawa kemasan ke titik pengumpulan sesuai jadwal. Ikuti petunjuk petugas agar kemasan bisa dipilah kembali dengan benar.'],
        ];

        foreach ($sections as $section => $values) {
            ContentSection::firstOrCreate(['section' => $section], $values);
        }

        $packaging = [];
        foreach ([
            'Botol kaca' => 'Botol serum atau toner berbahan kaca.',
            'Botol dan jar plastik' => 'Botol, pompa, atau jar plastik sesuai ketentuan titik.',
            'Tube kosong' => 'Kemasan tube dari skincare atau body care.',
        ] as $name => $description) {
            $packaging[] = PackagingType::firstOrCreate(['name' => $name], ['description' => $description])->id;
        }

        foreach ([
            ['Studio Perawatan Braga', 'Bandung', 'Area Braga', 'Sabtu, 10.00–15.00 WIB', [0, 1]],
            ['Pojok Daur Ulang Kampus', 'Jakarta', 'Area Tebet', 'Senin–Jumat, 09.00–16.00 WIB', [1, 2]],
            ['Ruang Komunitas Selatan', 'Tangerang Selatan', 'Area Bintaro', 'Minggu, 09.00–13.00 WIB', [0, 2]],
        ] as [$name, $city, $address, $hours, $accepted]) {
            $point = CollectionPoint::firstOrCreate(['name' => $name], [
                'city' => $city, 'address' => $address, 'hours' => $hours,
                'notes' => 'Lokasi dan jadwal ini hanya contoh.', 'visible' => true,
            ]);

            if ($point->wasRecentlyCreated) {
                $point->packagingTypes()->sync(array_map(fn ($index) => $packaging[$index], $accepted));
            }
        }

        foreach ([
            ['Bawa Balik', 'Pengumpulan', 'Rencana pengumpulan kemasan kosong bersama titik mitra. Mulai dengan membawa kemasan bersih yang sudah dipilah.'],
            ['Kelas Pilah Kemasan', 'Edukasi', 'Sesi pengenalan jenis kemasan skincare dan cara menyiapkannya sebelum diserahkan.'],
            ['Mitra Sirkular', 'Kolaborasi', 'Program kerja sama berbayar bagi kampus, salon, komunitas, serta brand atau perusahaan yang ingin menjalankan kampanye pengumpulan dan edukasi.'],
        ] as [$title, $category, $description]) {
            Campaign::firstOrCreate(['title' => $title], [
                'category' => $category, 'description' => $description, 'visible' => true,
            ]);
        }

        foreach (['Kampus', 'Salon atau barbershop', 'Komunitas', 'Brand atau perusahaan', 'Mitra pengolah limbah'] as $name) {
            PartnerType::firstOrCreate(['name' => $name]);
        }
    }
}
