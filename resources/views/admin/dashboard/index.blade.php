@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<h1>Dashboard Admin</h1>

<div class="row">
    <div class="col-md-3">
        <div class="card p-3 mb-3">
            <h5>Total User</h5>
            <p>{{ $totalUser }}</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 mb-3">
            <h5>Total UMKM</h5>
            <p>{{ $totalUmkm }}</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 mb-3">
            <h5>Total Berita</h5>
            <p>{{ $totalNews }}</p>
        </div>
    </div>
</div>

{{-- Notifikasi Pending UMKM --}}
@if($pendingUmkmCount > 0)
    <div class="alert alert-warning mt-4">
        Ada <strong>{{ $pendingUmkmCount }}</strong> UMKM menunggu persetujuan.
    </div>

    <div class="card mt-3">
        <div class="card-header">
            UMKM Pending Terbaru
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Pemilik</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingUmkms as $umkm)
                        <tr>
                            <td>{{ $umkm->nama }}</td>
                            <td>{{ $umkm->pemilik ?? '-' }}</td>
                            <td>{{ $umkm->created_at->diffForHumans() }}</td>
                            <td>
                                <form action="{{ route('admin.umkm.approve', $umkm->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                </form>
                                <form action="{{ route('admin.umkm.reject', $umkm->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

{{-- Revisi Pending --}}
@if($pendingRevisions->count() > 0)
<div class="alert alert-info mt-4">
    Ada <strong>{{ $pendingRevisions->count() }}</strong> revisi UMKM menunggu persetujuan.
</div>

<div class="card mt-3">
    <div class="card-header">Revisi UMKM Pending Terbaru</div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama UMKM</th>
                    <th>User</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingRevisions as $rev)
                <tr>
                    <td>{{ $rev->nama }}</td>
                    <td>{{ $rev->umkm->user->name }}</td>
                    <td>{{ $rev->created_at->diffForHumans() }}</td>
                    <td>
                        <form action="{{ route('admin.revision.approve', $rev->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success btn-sm">Approve</button>
                        </form>
                        <form action="{{ route('admin.revision.reject', $rev->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
