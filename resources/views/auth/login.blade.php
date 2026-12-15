@extends('layouts.app')

@section('content')
<div class="row justify-content-center min-vh-100">
    <div class="col-md-6 col-lg-5 d-flex align-items-center">
        <div class="card w-100 shadow-sm border border-custom">
            <div class="card-header bg-surface border-bottom border-custom text-center py-4">
                <h4 class="mb-0 text-ocean fw-bold"><i class="bi bi-water"></i> Login Admin Astra Beach</h4>
            </div>
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form method="POST" action="/login">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" placeholder="Masukkan username" required>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-ocean w-100 py-2 fw-semibold">
                        Masuk
                    </button>
                </form>

                <div class="text-center mt-3">
                    <p class="mb-0 text-muted small">Kembali ke <a href="/" class="text-ocean text-decoration-none">Beranda</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection