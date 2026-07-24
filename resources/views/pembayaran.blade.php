@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow border-0">
            <div class="card-header bg-success text-white">
                <h4 class="fw-bold text-center mt-2">Menunggu Pembayaran</h4>
            </div>
            <div class="card-body p-4">
                <h5 class="mb-3 text-center">Halo, <strong>{{ $order->nama_pemesan }}</strong>!</h5>
                <p class="text-center">Terima kasih, pesanan Anda telah kami catat. Berikut rinciannya:</p>
                
                <ul class="list-group mb-4">
                    @foreach($order->items as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold">{{ $item->product->nama_bumbu }}</span><br>
                                <small class="text-muted">{{ $item->jumlah }} pcs x Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</small>
                            </div>
                            <span class="fw-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="alert alert-warning mb-4 text-center">
                    <p class="mb-1">Silakan transfer Total Tagihan berikut:</p>
                    <h2 class="fw-bold text-danger">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</h2>
                </div>

                <div class="mb-4 text-center">
                    <p class="mb-1 fw-bold">Transfer ke Rekening BLU:</p>
                    <h3 class="fw-bold">0098-7474-1779</h3>
                    <p class="text-muted small">a.n. STEVEN COKRO</p>
                </div>
                <hr>
                <p class="mb-3 text-center">Jika sudah transfer, segera konfirmasi ke WhatsApp kami:</p>

                <!-- Tombol Konfirmasi WA -->
                @php
                    $rincian_pesanan = "";
                    foreach($order->items as $item) {
                        $rincian_pesanan .= "- " . $item->product->nama_bumbu . " (" . $item->jumlah . " pcs)\n";
                    }

                    $teksWa = "Halo Admin Jastip Bumbu, saya *" . $order->nama_pemesan . "* (WA: " . $order->no_wa . ") ingin konfirmasi pembayaran sebesar *Rp " . number_format($order->total_bayar, 0, ',', '.') . "*.\n\nRincian Pesanan:\n" . $rincian_pesanan;
                    
                    $linkWa = "https://wa.me/6281285648886?text=" . urlencode($teksWa);
                @endphp

                <a href="{{ $linkWa }}" target="_blank" class="btn btn-success w-100 fw-bold py-2 mb-2">
                    Konfirmasi via WhatsApp
                </a>
                <a href="/" class="btn btn-outline-secondary w-100">Belanja Lagi</a>
            </div>
        </div>
    </div>
</div>
@endsection