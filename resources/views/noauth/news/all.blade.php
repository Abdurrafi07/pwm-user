@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h3 class="mb-4 fw-bold">Semua Berita</h3>
    <div class="row">
        @foreach($news as $item)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    @if($item->gambar)
                        <img src="{{ asset('storage/' . $item->gambar) }}" 
                            class="card-img-top"
                            alt="{{ $item->judul }}"
                            style="height: 200px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <h6 class="card-title fw-bold">
                            {{ Str::limit($item->judul, 60, '...') }}
                        </h6>
                        <p class="card-text text-muted">
                            {{ Str::limit($item->deskripsi, 100, '...') }}
                        </p>
                        <small class="text-secondary d-block mb-2">
                            {{ $item->created_at->format('d M Y') }} | {{ $item->penulis }}
                        </small>
                        <a href="{{ route('noauth.news.show', $item->id) }}" class="btn btn-sm btn-primary">
                            Baca Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $news->links() }}
    </div>
</div>
@endsection
