@extends('dashboard')

@section('content')
<h1 class="mt-2">Index</h1>
<div class="row">
    <div class="card me-3" style="width: 18rem;">
        <div class="card-body">
          <h5 class="card-title"><i class="fa-solid fa-book"></i> Buku</h5>
          <p class="card-text">Jumlah Record : {{ $buku }}</p>
        </div>
    </div>
    <div class="card me-3" style="width: 18rem;">
        <div class="card-body">
          <h5 class="card-title"><i class="fa-solid fa-font"></i> Jenis Buku</h5>
          <p class="card-text">Jumlah Record :  {{ $jenis }}</p>
        </div>
    </div>
    <div class="card me-3" style="width: 18rem;">
        <div class="card-body">
          <h5 class="card-title"><i class="fa-solid fa-fingerprint"></i> Identitas Buku</h5>
          <p class="card-text">Jumlah Record :  {{ $identitas }}</p>
        </div>
    </div>
</div>
@endsection