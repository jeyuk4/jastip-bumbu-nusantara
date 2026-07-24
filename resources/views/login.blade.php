@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-danger">🌶️ Jastip Bumbu</h2>
                    <p class="text-muted">Silakan isi data diri untuk mulai memesan</p>
                </div>

                <form action="/login" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nama Lengkap</label>
                        <input type="text" name="nama_pemesan" class="form-control form-control-lg" placeholder="Masukkan nama Anda" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small">Nomor WhatsApp</label>
                        <input type="text" name="no_wa" class="form-control form-control-lg" placeholder="Contoh: 08123456789" required>
                    </div>
                    <button type="submit" class="btn btn-danger btn-lg w-100 fw-bold rounded-pill">Mulai Belanja</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection