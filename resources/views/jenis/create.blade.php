@extends('dashboard')

@section('content')
<h1 class="mt-2">Tambah Jenis Buku</h1>
<div class="card mb-4">
    <div class="card-header">
        <i class="fa-solid fa-plus me-1"></i>
        Silahkan Isi Kolom Dibawah Ini
    </div>
    <div class="card-body">
        {{-- @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif --}}
        <form action="{{ route('dashboard.jenis.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Nama Jenis Buku : </label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Nama Jenis Buku" name="jenis_buku">
                    @error('jenis_buku')
                        <small class="text-danger">{{ $errors->first('jenis_buku') }}</small>
                    @enderror
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
            <a href="{{ route('dashboard.jenis.index') }}" class="btn btn-warning mb-4 float-end" role="button">Kembali</a>
        </form>
    </div>
</div>
@endsection
