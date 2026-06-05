@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Back Navigation -->
    <div class="mb-4">
        @auth
            @if(Auth::user()->hasRole('mahasiswa'))
                <a href="{{ route('mahasiswa.events.index') }}" class="text-decoration-none small fw-bold"><i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Kegiatan</a>
            @else
                <a href="{{ route('welcome') }}#events-list" class="text-decoration-none small fw-bold"><i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda</a>
            @endif
        @else
            <a href="{{ route('welcome') }}#events-list" class="text-decoration-none small fw-bold"><i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda</a>
        @endauth
    </div>

    <div class="row g-4">
        <!-- Event Details Column -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm overflow-hidden p-0 mb-4">
                @if($kegiatan->image_path)
                    <img src="{{ asset('storage/' . $kegiatan->image_path) }}" class="img-fluid" style="width: 100%; max-height: 400px; object-fit: cover;">
                @else
                    <div class="d-flex align-items-center justify-content-center text-white py-5" style="height: 250px; background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);">
                        <i class="fa-solid fa-graduation-cap display-1 opacity-50"></i>
                    </div>
                @endif
                
                <div class="p-4 p-md-5">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3">Kegiatan Terverifikasi</span>
                    <h2 class="fw-bold text-slate-900 mb-3">{{ $kegiatan->nama_kegiatan }}</h2>
                    
                    <div class="d-flex flex-wrap gap-4 text-muted small border-top border-bottom py-3 mb-4">
                        <div><i class="fa-regular fa-calendar-days text-primary me-2"></i> {{ \Carbon\Carbon::parse($kegiatan->tanggal)->translatedFormat('l, d F Y') }}</div>
                        <div><i class="fa-regular fa-clock text-primary me-2"></i> {{ \Carbon\Carbon::parse($kegiatan->waktu)->format('H:i') }} WIB</div>
                        <div><i class="fa-solid fa-location-dot text-primary me-2"></i> {{ $kegiatan->tempat }}</div>
                    </div>

                    <h5 class="fw-bold text-slate-900 mb-3">Deskripsi Kegiatan</h5>
                    <div class="text-secondary" style="line-height: 1.8; font-size: 1.05rem; white-space: pre-line;">
                        {{ $kegiatan->deskripsi }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Registration Card Widget Column -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 2rem; z-index: 10;">
                <h5 class="fw-bold text-slate-900 mb-3 border-bottom pb-2">Pendaftaran Kegiatan</h5>
                
                <!-- Event Quota Stats -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between text-sm mb-1">
                        <span class="text-muted">Total Kuota</span>
                        <span class="fw-bold">{{ $kegiatan->kuota }} Peserta</span>
                    </div>
                    <div class="d-flex justify-content-between text-sm mb-2">
                        <span class="text-muted">Terdaftar</span>
                        <span class="fw-bold text-primary">{{ $registeredCount }} Peserta</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $kegiatan->kuota > 0 ? min(($registeredCount / $kegiatan->kuota) * 100, 100) : 0 }}%"></div>
                    </div>
                </div>

                <div class="d-flex align-items-center mb-4 p-3 bg-light rounded">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div>
                        <div class="small text-muted">Penyelenggara:</div>
                        <div class="fw-bold text-slate-900">{{ $kegiatan->panitia->name }}</div>
                    </div>
                </div>

                <!-- Registration Actions -->
                <div class="d-grid gap-2">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg shadow-sm py-2.5">
                            <i class="fa-solid fa-right-to-bracket me-2"></i> Login untuk Mendaftar
                        </a>
                        <span class="text-muted small text-center">Belum punya akun? <a href="{{ route('register') }}">Daftar disini</a></span>
                    @else
                        @if(Auth::user()->hasRole('mahasiswa'))
                            @if($isRegistered)
                                <div class="alert alert-success border-0 mb-3 text-center" role="alert">
                                    <i class="fa-solid fa-circle-check fa-lg mb-2 d-block"></i>
                                    <strong>Anda telah terdaftar!</strong>
                                    <div class="small text-muted mt-1 mb-2">Tiket Anda: <code>{{ $registration->ticket_code }}</code></div>
                                    <a href="{{ route('mahasiswa.ticket.show', $registration->id) }}" class="btn btn-success btn-sm w-100 mt-1"><i class="fa-solid fa-qrcode me-1"></i> Lihat Tiket QR</a>
                                </div>
                            @elseif($isFull)
                                <button class="btn btn-secondary btn-lg py-2.5" disabled>
                                    <i class="fa-solid fa-users-slash me-2"></i> Kuota Penuh
                                </button>
                            @else
                                <form action="{{ route('mahasiswa.events.register', $kegiatan->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm py-2.5" onclick="return confirm('Apakah Anda yakin ingin mendaftar kegiatan ini?')">
                                        <i class="fa-solid fa-user-plus me-2"></i> Daftar Sekarang
                                    </button>
                                </form>
                            @endif
                        @else
                            <div class="alert alert-info border-0 mb-0 small" role="alert">
                                <i class="fa-solid fa-circle-info me-2"></i> Anda masuk sebagai <strong>{{ Auth::user()->roles->first()?->name }}</strong>. Pendaftaran hanya dapat dilakukan oleh Mahasiswa.
                            </div>
                        @endif
                    @endguest
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
