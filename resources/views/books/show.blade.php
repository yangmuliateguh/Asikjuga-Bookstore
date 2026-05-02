@extends('dashboard')

@section('content')
<h1 class="mt-2">Detail Buku</h1>
<div class="card mb-4">
    <div class="card-header">
        <i class="fa-solid fa-book me-1"></i>
        Rincian Data Pada Buku
    </div>
    <div class="row  mt-3 ms-3">
        <div class="col float-start">
            @if ($datas->photo)
                <img src="{{ asset('storage/photo/' . $datas->photo) }}" class="img rounded float-start" style="max-width: 100%" alt="{{ $datas->title }}" >
            @else
                <img src="{{ asset('no-image.png') }}" class="img rounded float-start" style="max-width: 100%" alt="{{ $datas->title }}" >
        @endif
        </div>
        <div class="col ms-3 float-end">
            <div class="card">
                <h5 class="card-header">{{ $datas->title  }}</h5>
                <div class="card-body">
                  <ul class="list-group list-group-flush">
                        <li class="list-group-item">Penulis : {{ $datas->writer }}</li>
                        <li class="list-group-item">No ISBN : {{ !empty($datas->isbns->no_isbn) ? $datas->isbns->no_isbn : '-' }}</li>
                        <li class="list-group-item">Jenis Buku : {{ !empty($datas->jenisBuku->jenis_buku) ? $datas->jenisBuku->jenis_buku : '-' }}</li>
                        <li class="list-group-item">Kategori : @foreach ($datas->identity as $item)
                            {{ $item->identitas_buku }},
                        @endforeach
                        </li>
                        <li class="list-group-item">Harga : Rp.{{ $datas->price }}</li>
                  </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <h5>Description: </h5
        <p class="card-text">{{ $datas->summary }}</p>
        <a href="{{ route('dashboard.books.edit', $datas->id) }}" class="btn btn-primary">Update</a>
        <a href="{{ route('dashboard.books.index') }}" class="btn btn-warning mb-4 float-end" role="button">Kembali</a>
    </div>
</div>
@endsection