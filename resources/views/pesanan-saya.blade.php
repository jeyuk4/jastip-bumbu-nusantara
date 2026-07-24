@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h3 class="fw-bold">📦 Status Pesanan Saya</h3>
        <p class="text-muted">Pantau riwayat dan status pesanan Jastip Anda di sini.</p>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        @forelse($orders as $order)
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <span class="fw-bold">Order #{{ $order->id }}</span>
                <span class="text-muted small">{{ $order->created_at->format('d M Y, H:i') }}</span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <ul class="list-unstyled mb-0">
                            @foreach($order->items as $item)
                                <li>✔️ {{ $item->product->nama_bumbu }} <span class="text-muted">({{ $item->jumlah }} pcs)</span></li>
                            @endforeach
                        </ul>
                        <h5 class="mt-3 fw-bold text-danger">Total: Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</h5>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0 d-flex flex-column justify-content-center align-items-md-end">
                        <p class="mb-1 small text-muted">Status Pesanan:</p>
                        <h4>
                            <span class="badge 
                                {{ $order->status == 'Selesai' ? 'bg-success' : 
                                   ($order->status == 'Telah Dibeli' ? 'bg-info text-dark' : 
                                   ($order->status == 'Dikonfirmasi' ? 'bg-primary' : 'bg-secondary')) }}">
                                {{ $order->status }}
                            </span>
                        </h4>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-5 bg-white shadow-sm rounded">
            <h4 class="text-muted">Belum ada pesanan.</h4>
            <a href="/" class="btn btn-danger mt-3">Mulai Belanja</a>
        </div>
        @endforelse
    </div>
</div>
@endsection