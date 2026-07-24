@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow border-0">
            <div class="card-header bg-white">
                <h4 class="fw-bold text-center mt-2">Formulir Pesanan</h4>
            </div>
            <div class="card-body p-4">
                <div class="alert alert-info">
                    Anda akan memesan: <strong>{{ $bumbu->nama_bumbu }}</strong><br>
                    Harga Satuan: Rp {{ number_format($bumbu->harga, 0, ',', '.') }}
                </div>

                <form action="/pesan/{{ $bumbu->id }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Pemesan</label>
                        <input type="text" name="nama_pemesan" class="form-control" placeholder="Masukkan nama Anda" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Jumlah Pesanan</label>
                        <input type="number" name="jumlah" class="form-control" value="1" min="1" required>
                    </div>
                    
                    <button type="submit" class="btn btn-danger w-100 fw-bold mb-2">Konfirmasi Pesanan</button>
                    <a href="/" class="btn btn-secondary w-100">Batal / Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection