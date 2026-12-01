@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12 d-flex justify-content-between align-items-center">
        <h3 class="fw-bold">🌶️ Kelola Katalog Bumbu</h3>
        <a href="/admin/pesanan" class="btn btn-outline-primary">&larr; Kembali ke Pesanan</a>
    </div>
</div>

<div class="row">
    <!-- Kolom Form Tambah Produk -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-danger text-white fw-bold">Tambah Bumbu Baru</div>
            <div class="card-body">
                <form action="/admin/produk" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Bumbu</label>
                        <input type="text" name="nama_bumbu" class="form-control" placeholder="Misal: Bumbu Soto Ayam" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Gambar Bumbu</label>
                        <input type="file" name="image" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" placeholder="15000" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Berat (Gram)</label>
                        <input type="number" name="berat_gram" class="form-control" placeholder="200" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-bold">Simpan Produk</button>
                    
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Tabel Daftar Produk -->
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-0 table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nama Bumbu</th>
                            <th>Harga</th>
                            <th>Berat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bumbus as $bumbu)
                        <tr>
                            <td class="text-muted">#{{ $bumbu->id }}</td>
                            <td class="fw-bold">{{ $bumbu->nama_bumbu }}</td>
                            <td>Rp {{ number_format($bumbu->harga, 0, ',', '.') }}</td>
                            <td>{{ $bumbu->berat_gram }} gr</td>
                            <td>
                                <!-- Form Hapus Produk -->
                                <form action="/admin/produk/{{ $bumbu->id }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus bumbu ini secara permanen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection