@extends('dashboard')

@section('content')
<h1 class="mt-2">Daftar Buku</h1>
<div class="card mb-4">
    <div class="card-header">
        <i class="fa-solid fa-book me-1"></i>
        Daftar Buku-Buku Yang Ada
    </div>
    <div class="card-body">
        <a href="{{ route('dashboard.books.create') }}" class="btn btn-primary" role="button">Tambah Buku</a>
        <form class="d-none d-md-inline-block form-inline mb-2 float-end">
            <div class="input-group">
                <input class="form-control" type="text" name="q"  placeholder="Cari Buku" />
                <button class="btn btn-primary" id="btnNavbarSearch" type="submit"><i class="fas fa-search"></i></button>
            </div>
        </form>
        @if ($message = Session::get('success'))
            <div class="alert alert-success mt-3">
                <p>{{$message}}</p>
            </div>
        @endif
        <table class="table mt-2">
            <thead>
                <tr class="table-primary">
                <th scope="col">id</th>
                <th scope="col">Nama Buku</th>
                <th scope="col">Pengarang</th>
                <th scope="col">Harga Buku</th>
                <th scope="col">No ISBN</th>
                <th scope="col">Jenis Buku</th>
                <th scope="col"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($datas as $data)
                    <tr>
                        <th scope="row">{{ $data->id }}</th>
                        <td>{{ $data->title }}</td>
                        <td>{{ $data->writer }}</td>
                        <td>Rp. {{ $data->price }}</td>
                        <td>{{ !empty($data->isbns->no_isbn) ? $data->isbns->no_isbn : '-' }}</td>
                        <td>{{ !empty($data->jenisBuku->jenis_buku) ? $data->jenisBuku->jenis_buku : '-' }}</td>
                        <td>
                            <form action="{{ route('dashboard.books.destroy', $data->id) }}" method="post">
                                <a href="{{ route('dashboard.books.edit', $data->id) }}" class="btn btn-primary btn-sm" role="button">
                                    <i class="fa-solid fa-pen-to-square me-1"></i>
                                </a>
                                <a href="{{ route('dashboard.books.show', $data->id) }}" class="btn btn-success btn-sm" role="button">
                                    <i class="fa-solid fa-circle-info me-1"></i>
                                </a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fa-solid fa-trash me-1"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $datas->links() }}
    </div>
</div>
@endsection
