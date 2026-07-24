@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12 d-flex justify-content-between align-items-center">
        <h3 class="fw-bold">📦 Manajemen Pesanan</h3>
        <div>
    <a href="/admin/produk" class="btn btn-outline-danger me-2">Beralih ke Kelola Produk &rarr;</a>
    <a href="/admin/logout" class="btn btn-dark">Keluar Admin</a>
</div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-danger">
                <tr>
                    <th>ID</th>
                    <th>Tgl Masuk</th>
                    <th>Pelanggan</th>
                    <th>Rincian Pesanan</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                    <th>Aksi (Ubah Status)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td class="fw-bold">#{{ $order->id }}</td>
                    <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                    <td>
                        <strong>{{ $order->nama_pemesan }}</strong><br>
                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', $order->no_wa) }}" target="_blank" class="text-success text-decoration-none small">
                            Chat WA
                        </a>
                    </td>
                    <td>
                        <ul class="mb-0 ps-3 small">
                            @foreach($order->items as $item)
                                <li>{{ $item->product->nama_bumbu }} ({{ $item->jumlah }}x)</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="fw-bold text-danger">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge 
                            {{ $order->status == 'Selesai' ? 'bg-success' : 
                               ($order->status == 'Telah Dibeli' ? 'bg-info text-dark' : 
                               ($order->status == 'Dikonfirmasi' ? 'bg-primary' : 'bg-secondary')) }}">
                            {{ $order->status }}
                        </span>
                    </td>
                    <td>
                        <form action="/admin/pesanan/{{ $order->id }}/status" method="POST" class="d-flex">
                            @csrf
                            <select name="status" class="form-select form-select-sm me-2" required>
                                <option value="Menunggu Konfirmasi" {{ $order->status == 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                                <option value="Dikonfirmasi" {{ $order->status == 'Dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                                <option value="Telah Dibeli" {{ $order->status == 'Telah Dibeli' ? 'selected' : '' }}>Telah Dibeli</option>
                                <option value="Selesai" {{ $order->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">Belum ada pesanan masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection