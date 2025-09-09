<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umkm_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('umkm_id')->constrained('umkms')->cascadeOnDelete();
            $table->string('nama');
            $table->string('pemilik')->nullable();
            $table->string('alamat')->nullable();
            $table->string('no_telp')->nullable();
            $table->unsignedInteger('jumlah_karyawan')->nullable();
            $table->foreignId('kategori_id')->constrained('kategoris')->cascadeOnDelete();
            $table->foreignId('daerah_id')->constrained('daerahs')->cascadeOnDelete();
            $table->foreignId('sektor_id')->constrained('sektors')->cascadeOnDelete();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umkm_revisions');
    }
};
