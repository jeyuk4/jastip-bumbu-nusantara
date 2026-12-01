@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12 mb-3">
        <h3 class="fw-bold">Katalog Bumbu Tersedia</h3>
        <p class="text-muted">Pilih bumbu yang Anda inginkan, masukkan ke keranjang, lalu checkout sekaligus!</p>
    </div>

    @foreach ($bumbus as $bumbu)
    <div class="col-md-3 mb-4">
        <div class="card h-100 shadow-sm border-2">
            <img src="{{ $bumbu->image ? asset('storage/' . $bumbu->image) : asset('images/default-spice.jpg') }}" 
         class="card-img-top" 
         alt="{{ $bumbu->nama_bumbu }}"
         style="width: 70%; height: 350px; object-fit: contain; margin: auto;">
            <div class="card-body">
                <h5 class="card-title text-danger fw-bold">{{ $bumbu->nama_bumbu }}</h5>
                <h6 class="card-subtitle mb-2 text-muted">Berat: {{ $bumbu->berat_gram }} gram</h6>
                <h4 class="mt- text-success fw-bold">Rp {{ number_format($bumbu->harga, 0, ',', '.') }}</h4>
            </div>
            <div class="card-footer bg-white border-0 pb-3">
                <!-- Tombol ini sekarang mengarah ke rute tambah-keranjang -->
                <a href="/tambah-keranjang/{{ $bumbu->id }}" class="btn btn-outline-danger w-100 fw-bold">
                    + Tambah ke Keranjang
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection