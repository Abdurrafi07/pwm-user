<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Models\UmkmRevision;
use App\Models\News;
use App\Models\Pengurus;
use App\Models\User; // <- Tambahkan ini
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $totalUmkm     = Umkm::count();
        $totalNews     = News::count();
        $totalUser     = User::count(); // Total user

        // ambil UMKM yang masih pending
        $pendingUmkmCount = Umkm::where('status', 'pending')->count();
        $pendingUmkms     = Umkm::where('status', 'pending')->latest()->take(5)->get();

        // ambil revisi UMKM yang pending
        $pendingRevisions = UmkmRevision::where('status', 'pending')->latest()->take(5)->get();

        return view('admin.dashboard.index', compact(
            'totalUmkm',
            'totalNews',
            'totalUser',
            'pendingUmkmCount',
            'pendingUmkms',
            'pendingRevisions'
        ));
    }

    // Approve UMKM baru
    public function approve(Umkm $umkm)
    {
        $umkm->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'UMKM disetujui.');
    }

    // Reject UMKM baru
    public function reject(Umkm $umkm)
    {
        $umkm->update(['status' => 'rejected']);
        return redirect()->back()->with('error', 'UMKM ditolak.');
    }

    // Approve revisi UMKM
    public function approveRevision(UmkmRevision $revision)
    {
        $umkm = $revision->umkm;
        $umkm->update([
            'nama'            => $revision->nama,
            'pemilik'         => $revision->pemilik,
            'alamat'          => $revision->alamat,
            'no_telp'         => $revision->no_telp,
            'jumlah_karyawan' => $revision->jumlah_karyawan,
            'kategori_id'     => $revision->kategori_id,
            'daerah_id'       => $revision->daerah_id,
            'sektor_id'       => $revision->sektor_id,
            'status'          => 'approved'
        ]);

        $revision->update(['status' => 'approved']);

        return redirect()->back()->with('success', 'Revisi UMKM disetujui.');
    }

    // Reject revisi UMKM
    public function rejectRevision(UmkmRevision $revision)
    {
        $revision->update(['status' => 'rejected']);

        return redirect()->back()->with('error', 'Revisi UMKM ditolak.');
    }
}
