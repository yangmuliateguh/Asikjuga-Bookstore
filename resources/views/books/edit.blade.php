@extends('dashboard')

@section('content')
<h1 class="mt-2">Update Buku</h1>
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
        <form action="{{ route('dashboard.books.update', $datas->id) }}" method="post"  enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Nama Buku : </label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Nama Buku" name="title" value="{{ $datas->title }}">
                    @error('title')
                        <small class="text-danger">{{ $errors->first('title') }}</small>
                    @enderror
                </div>
            </div>
            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Nama Pengarang : </label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Nama Pengarang" name="writer" value="{{ $datas->writer }}">
                    @error('writer')
                        <small class="text-danger">{{ $errors->first('writer') }}</small>
                    @enderror
                </div>
            </div>
            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Harga : </label>
                <div class="col-sm-10">
                    <div class="input-group mb-3">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control" placeholder="Harga" name="price" value="{{ $datas->price }}">
                    </div>
                    @error('price')
                        <small class="text-danger">{{ $errors->first('price') }}</small>
                    @enderror
                </div>
            </div>
            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">No ISBN :</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="No ISBN" name="no_isbn" 
                    value="{{ !empty($datas->isbns->no_isbn) ? $datas->isbns->no_isbn : ''}}">
                    @error('no_isbn')
                        <small class="text-danger">{{ $errors->first('no_isbn') }}</small>
                    @enderror
                </div>
            </div>
            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Jenis Buku :</label>
                <div class="col-sm-10">
                    <select class="form-select" name='jenis_id'>
                        <option value="">Pilih Jenis Buku</option>
                        @foreach ($jenis as $j)
                            <option value="{{ $j->id }}" {{ old('jenis_id', $j->id) == $j->id ? 'selected' : '' }}>{{ $j->jenis_buku }}</option>
                        @endforeach
                    </select>
                    @error('jenis_id')
                        <small class="text-danger">{{ $errors->first('jenis_id') }}</small>
                    @enderror
                </div>
            </div>
            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Identias Buku :</label>
                <div class="col-sm-10 form-check">
                    @foreach ($identitas as $item)
                    <input type="checkbox" name="identitas_buku[]" value="{{ $item->id }}">
                        <label class="form-check-label">
                            {{ $item->identitas_buku }}
                        </label><br>
                    @endforeach
                    @error('identitas_buku[]')
                        <small class="text-danger">{{ $errors->first('identitas_buku[]') }}</small>
                    @enderror
                </div>
            </div>           
            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Description  : </label>
                <div class="col-sm-10">
                    <textarea class="form-control"rows="3" name="summary" placeholder="Description">{{ $datas->summary }}</textarea>
                    @error('summary')
                        <small class="text-danger">{{ $errors->first('summary') }}</small>
                    @enderror
                </div>
            </div>
            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Gambar : </label>
                <div class="col-sm-10">
                    <input class="form-control" type="file" id="formFile" name="photo">
                    @error('photo')
                        <small class="text-danger">{{ $errors->first('photo') }}</small>
                    @enderror
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('dashboard.books.index') }}" class="btn btn-warning mb-4 float-end" role="button">Kembali</a>
        </form>
    </div>
</div>
@endsection
