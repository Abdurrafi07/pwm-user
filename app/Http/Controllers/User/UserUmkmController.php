<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Models\UmkmRevision;
use App\Models\Kategori;
use App\Models\Daerah;
use App\Models\Sektor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserUmkmController extends Controller
{
    public function index()
    {
        $umkm = Auth::user()->umkm; // ambil UMKM milik user
        return view('user.umkm.index', compact('umkm'));
    }

    public function create()
    {
        if (Auth::user()->umkm) {
            return redirect()->route('user.umkm.index')
                ->with('error', 'Anda sudah memiliki UMKM');
        }

        $kategoris = Kategori::all();
        $daerahs   = Daerah::all();
        $sektors   = Sektor::all();

        return view('user.umkm.create', compact('kategoris', 'daerahs', 'sektors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'         => 'required|string|max:255',
            'kategori_id'  => 'required',
            'daerah_id'    => 'required',
            'sektor_id'    => 'required',
            'pemilik'      => 'nullable|string|max:255',
            'alamat'       => 'nullable|string|max:255',
            'no_telp'      => 'nullable|string|max:20',
            'jumlah_karyawan' => 'nullable|integer',
        ]);

        Auth::user()->umkm()->create($request->all() + ['status' => 'pending']);

        return redirect()->route('user.umkm.index')
            ->with('success', 'UMKM berhasil dibuat. Menunggu persetujuan admin.');
    }

    public function edit(Umkm $umkm)
    {
        if ($umkm->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $kategoris = Kategori::all();
        $daerahs   = Daerah::all();
        $sektors   = Sektor::all();

        return view('user.umkm.edit', compact('umkm', 'kategoris', 'daerahs', 'sektors'));
    }

    public function update(Request $request, Umkm $umkm)
    {
        if ($umkm->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'nama'         => 'required|string|max:255',
            'kategori_id'  => 'required',
            'daerah_id'    => 'required',
            'sektor_id'    => 'required',
            'pemilik'      => 'nullable|string|max:255',
            'alamat'       => 'nullable|string|max:255',
            'no_telp'      => 'nullable|string|max:20',
            'jumlah_karyawan' => 'nullable|integer',
        ]);

        // simpan revisi ke tabel umkm_revisions
        UmkmRevision::create([
            'umkm_id'        => $umkm->id,
            'nama'           => $request->nama,
            'pemilik'        => $request->pemilik,
            'alamat'         => $request->alamat,
            'no_telp'        => $request->no_telp,
            'jumlah_karyawan'=> $request->jumlah_karyawan,
            'kategori_id'    => $request->kategori_id,
            'daerah_id'      => $request->daerah_id,
            'sektor_id'      => $request->sektor_id,
            'status'         => 'pending'
        ]);

        return redirect()->route('user.umkm.index')
            ->with('success', 'UMKM berhasil diperbarui. Menunggu persetujuan admin.');
    }
}
