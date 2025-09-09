<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('news')->insert([
            [
                'judul'     => 'UMKM PWM DIY Kembangkan Ekonomi Umat',
                'deskripsi' => 'PWM DIY mendorong UMKM lokal untuk terus tumbuh melalui pelatihan digital marketing, akses permodalan, dan jejaring distribusi. Program ini diharapkan menjadi pilar penguatan ekonomi umat di Daerah Istimewa Yogyakarta.',
                'gambar'    => 'umkm1.png',
                'penulis'   => 'Admin PWM DIY',
                'created_at'=> Carbon::now(),
                'updated_at'=> Carbon::now(),
            ],
            [
                'judul'     => 'Pameran UMKM PWM DIY 2025',
                'deskripsi' => 'PWM DIY sukses menggelar pameran UMKM yang melibatkan ratusan pelaku usaha lokal. Acara ini menjadi ajang promosi produk unggulan seperti batik, kuliner khas, dan kerajinan tangan yang mendapat respon positif dari masyarakat.',
                'gambar'    => 'umkm2.png',
                'penulis'   => 'Tim Redaksi',
                'created_at'=> Carbon::now(),
                'updated_at'=> Carbon::now(),
            ],
            [
                'judul'     => 'Digitalisasi UMKM Bersama PWM DIY',
                'deskripsi' => 'PWM DIY meluncurkan program digitalisasi UMKM dengan menghadirkan platform e-commerce berbasis komunitas. Dengan langkah ini, pelaku usaha kecil dapat menjangkau konsumen lebih luas dan meningkatkan daya saing di era digital.',
                'gambar'    => 'umkm3.png',
                'penulis'   => 'Humas PWM DIY',
                'created_at'=> Carbon::now(),
                'updated_at'=> Carbon::now(),
            ],
        ]);
    }
}
