@extends('dashboard')

@section('content')
<h1 class="mt-2">Daftar Identitas Buku</h1>
<div class="card mb-4">
    <div class="card-header">
        <i class="fa-solid fa-book me-1"></i>
        Daftar Identitas Yang Ada
    </div>
    <div class="card-body">
        <a href="{{ route('dashboard.identitas.create') }}" class="btn btn-primary" role="button">Tambah Identitas</a>
        @if ($message = Session::get('success'))
            <div class="alert alert-success mt-3">
                <p>{{$message}}</p>
            </div>
        @endif
        <table class="table mt-2">
            <thead>
                <tr class="table-primary">
                <th scope="col">id</th>
                <th scope="col">Identitas Buku</th>
                <th scope="col"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($datas as $data)
                    <tr>
                        <th scope="row">{{ $data->id }}</th>
                        <td>{{ $data->identitas_buku }}</td>
                        <td>
                            <form action="{{ route('dashboard.identitas.destroy', $data->id) }}" method="post">
                                <a href="{{ route('dashboard.identitas.edit', $data->id) }}" class="btn btn-primary btn-sm" role="button">
                                    <i class="fa-solid fa-pen-to-square me-1"></i>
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
</div>
@endsection
