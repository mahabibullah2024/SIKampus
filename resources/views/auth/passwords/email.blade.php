@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg p-4">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <i class="fa-solid fa-key text-primary display-4 mb-2" style="color: var(--primary-color);"></i>
                        <h3 class="fw-bold text-dark">Lupa Kata Sandi?</h3>
                        <p class="text-muted">Masukkan email Anda untuk menerima link reset kata sandi</p>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success border-0 shadow-sm mb-4" role="alert" style="border-radius: var(--border-radius);">
                            <i class="fa-solid fa-envelope-circle-check me-2"></i> {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold text-secondary">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-regular fa-envelope text-muted"></i></span>
                                <input id="email" type="email" class="form-control bg-light border-start-0 @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="nama@email.com" style="border-radius: 0 8px 8px 0;">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary btn-lg shadow-sm py-2">
                                <i class="fa-solid fa-paper-plane me-2"></i> Kirim Link Reset
                            </button>
                        </div>

                        <div class="text-center mt-3">
                            <a href="{{ route('login') }}" class="small text-decoration-none fw-semibold text-primary">Kembali ke Halaman Masuk</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
