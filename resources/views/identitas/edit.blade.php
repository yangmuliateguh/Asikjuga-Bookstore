@extends('dashboard')

@section('content')
<h1 class="mt-2">Update Identitas Buku</h1>
<div class="card mb-4">
    <div class="card-header">
        <i class="fa-solid fa-pen-to-square me-1"></i>
        Silahkan Mengganti Data Pada Kolom Dibawah Ini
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
        <form action="{{ route('dashboard.identitas.update', $datas->id) }}" method="post"  enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Nama Identitas Buku : </label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Nama Buku" name="identitas_buku" value="{{ $datas->identitas_buku }}">
                    @error('identitas_buku')
                        <small class="text-danger">{{ $errors->first('identitas_buku') }}</small>
                    @enderror
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('dashboard.identitas.index') }}" class="btn btn-warning mb-4 float-end" role="button">Kembali</a>
        </form>
    </div>
</div>
@endsection
