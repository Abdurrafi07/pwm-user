<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UmkmRevision extends Model
{
    use HasFactory;

    protected $fillable = [
        'umkm_id', 'nama', 'pemilik', 'alamat', 'no_telp',
        'jumlah_karyawan', 'kategori_id', 'daerah_id', 'sektor_id', 'status'
    ];

    public function umkm()
    {
        return $this->belongsTo(Umkm::class);
    }
}
