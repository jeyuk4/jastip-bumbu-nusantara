@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow border-0">
            <div class="card-header bg-dark text-white text-center py-3">
                <h4 class="mb-0 fw-bold">🔐 Login Admin Jastip</h4>
            </div>
            <div class="card-body p-4">
                
                @if($errors->any())
                    <div class="alert alert-danger shadow-sm">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="/admin/login" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Email Admin</label>
                        <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 fw-bold py-2">Masuk ke Dashboard</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection