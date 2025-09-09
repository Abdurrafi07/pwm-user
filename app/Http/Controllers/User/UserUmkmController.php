<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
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
        ]);

        Auth::user()->umkm()->create($request->all());

        return redirect()->route('user.umkm.index')->with('success', 'UMKM berhasil dibuat.');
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
        ]);

        $umkm->update($request->all());

        return redirect()->route('user.umkm.index')->with('success', 'UMKM berhasil diperbarui.');
    }
}
