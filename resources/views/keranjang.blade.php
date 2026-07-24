@extends('layouts.app')

@section('content')
<div class="row">
    <!-- Kolom Kiri: Daftar Keranjang -->
    <div class="col-md-7 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">Isi Keranjang Anda</div>
            <div class="card-body">
                @if(session('keranjang') && count(session('keranjang')) > 0)
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Bumbu</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(session('keranjang') as $id => $item)
                                <tr>
                                    <td>{{ $item['nama_bumbu'] }}</td>
                                    <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                                   <td>
    <form action="/update-keranjang/{{ $id }}" method="POST" class="d-flex align-items-center">
        @csrf
        <input type="number" name="jumlah" value="{{ $item['jumlah'] }}" class="form-control form-control-sm text-center me-2" style="width: 70px;" min="1">
        <button type="submit" class="btn btn-sm btn-primary">Update</button>
    </form>
</td>
                                    <td class="fw-bold">Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</td>
                                    <td>
                                        <a href="/hapus-keranjang/{{ $id }}" class="btn btn-sm btn-danger">Hapus</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end fw-bold fs-5">Total Pembayaran:</td>
                                <td colspan="2" class="text-danger fw-bold fs-5">Rp {{ number_format($total_bayar, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                @else
                    <div class="text-center py-4">
                        <p class="text-muted">Keranjang masih kosong.</p>
                        <a href="/" class="btn btn-danger">Mulai Belanja</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Form Data Pembeli (Hanya muncul jika ada isi keranjang) -->
    @if(session('keranjang') && count(session('keranjang')) > 0)
    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-danger text-white fw-bold">Data Pengiriman & Checkout</div>
            <div class="card-body">
                <form action="/checkout" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Pemesan</label>
<input type="text" name="nama_pemesan" class="form-control" value="{{ session('pelanggan')['nama'] }}" readonly>                    
</div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Nomor WhatsApp</label>
<input type="text" name="no_wa" class="form-control" value="{{ session('pelanggan')['wa'] }}" readonly>                    
</div>
                    
                    <button type="submit" class="btn btn-success w-100 fw-bold py-2">Proses Pesanan (Checkout)</button>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection