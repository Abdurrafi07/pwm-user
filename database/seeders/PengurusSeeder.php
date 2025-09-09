<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PengurusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('penguruses')->insert([
            [
                'nama'       => 'Drs. Ahmad Fauzi',
                'jabatan'    => 'Ketua',
                'deskripsi'  => 'Bertanggung jawab penuh atas arah kebijakan organisasi PWM DIY.',
                'gambar'     => 'pengurus1.png',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nama'       => 'Hj. Siti Rahmawati',
                'jabatan'    => 'Sekretaris',
                'deskripsi'  => 'Mengatur administrasi, surat-menyurat, dan dokumen penting organisasi.',
                'gambar'     => 'pengurus2.png',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nama'       => 'Ir. Budi Santoso',
                'jabatan'    => 'Bendahara',
                'deskripsi'  => 'Mengelola keuangan, laporan dana, serta transparansi anggaran PWM DIY.',
                'gambar'     => 'pengurus3.png',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
