<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'pemilik',
        'alamat',
        'no_telp',            // ✅ nomor telepon
        'jumlah_karyawan',    // ✅ jumlah karyawan
        'status',             // ✅ status UMKM
        'kategori_id',
        'daerah_id',
        'sektor_id',
        'user_id',            // ✅ relasi user
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function daerah()
    {
        return $this->belongsTo(Daerah::class);
    }

    public function sektor()
    {
        return $this->belongsTo(Sektor::class);
    }

        public function user()
    {
        return $this->belongsTo(User::class);
    }
}
