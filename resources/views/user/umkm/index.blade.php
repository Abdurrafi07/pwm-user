@extends('layouts.app')

@section('content')
<div class="container">
    <h1>UMKM Saya</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(!$umkm)
        <a href="{{ route('user.umkm.create') }}" class="btn btn-primary">Tambah Data</a>
    @else
        <div class="card p-3">
            <h3>{{ $umkm->nama }}</h3>
            <p>{{ $umkm->alamat }}</p>
            <a href="{{ route('user.umkm.edit', $umkm->id) }}" class="btn btn-warning">Edit Data</a>
        </div>
    @endif
</div>
@endsection
