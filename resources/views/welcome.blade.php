@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="bg-white py-5 mb-5 border-bottom overflow-hidden position-relative" style="margin-top: -1.5rem;">
    <!-- Decorative background elements -->
    <div class="position-absolute bg-primary opacity-10 rounded-circle" style="width: 400px; height: 400px; top: -100px; right: -100px; filter: blur(50px);"></div>
    <div class="position-absolute bg-info opacity-10 rounded-circle" style="width: 300px; height: 300px; bottom: -50px; left: -100px; filter: blur(50px);"></div>

    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-12">
                <span class="badge bg-indigo-soft text-indigo fw-bold px-3 py-2 rounded-pill mb-3" style="background: rgba(99, 102, 241, 0.1); color: var(--primary-color);">
                    🚀 Platform Event Kampus Terbesar
                </span>
                <h1 class="display-4 fw-extrabold text-slate-900 mb-3" style="letter-spacing: -1.5px; font-weight: 800; line-height: 1.15;">
                    Temukan Kegiatan <br><span class="text-primary" style="color: var(--primary-color) !important;">Terbaik Di Kampus Anda</span>
                </h1>
                <p class="lead text-secondary mb-4" style="font-size: 1.125rem;">
                    Daftar kegiatan, hadiri event dengan check-in QR Code yang mudah, dan unduh sertifikat resmi langsung setelah acara selesai. Semua dalam satu tempat!
                </p>
                <div class="d-flex flex-wrap gap-3">
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4 shadow">Mulai Sekarang</a>
                        <a href="#events-list" class="btn btn-outline-secondary btn-lg px-4">Jelajahi Event</a>
                    @else
                        <a href="{{ route('home') }}" class="btn btn-primary btn-lg px-4 shadow">Masuk ke Dashboard</a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block position-relative">
                <div class="d-flex justify-content-center">
                    <!-- Premium Glassmorphic Mockup Cards stacked -->
                    <div class="card p-4 border-0 shadow-lg position-relative" style="width: 380px; z-index: 2; transform: rotate(-3deg); background: rgba(255,255,255,0.95);">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1">Seminar</span>
                            <span class="text-muted"><i class="fa-regular fa-clock me-1"></i> Besok</span>
                        </div>
                        <h5 class="fw-bold mb-2">Seminar Nasional: Masa Depan AI</h5>
                        <p class="text-muted small mb-3"><i class="fa-solid fa-location-dot me-1"></i> Aula Utama Gedung C</p>
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <div class="small fw-semibold text-primary"><i class="fa-solid fa-users me-1"></i> Kuota Tersisa</div>
                            <span class="badge bg-primary rounded px-2 py-1">99 / 100</span>
                        </div>
                    </div>
                    <div class="card p-4 border-0 shadow-md position-absolute" style="width: 360px; z-index: 1; transform: translate(40px, 60px) rotate(6deg); background: rgba(255,255,255,0.7); filter: blur(0.5px);">
                        <h5 class="fw-bold text-muted mb-2">Workshop: UI/UX Modern</h5>
                        <p class="text-muted small mb-3"><i class="fa-solid fa-location-dot me-1"></i> Laboratorium RPL</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5" id="events-list">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-slate-900 mb-1">Daftar Event Mendatang</h2>
            <p class="text-muted mb-0">Ikuti berbagai kegiatan seru untuk meningkatkan softskill dan hardskill Anda.</p>
        </div>
        @auth
            @if(Auth::user()->hasRole('mahasiswa'))
                <a href="{{ route('mahasiswa.events.index') }}" class="btn btn-outline-primary">Lihat Semua Event</a>
            @endif
        @endauth
    </div>

    @if($events->isEmpty())
        <div class="card border-0 text-center py-5 shadow-sm">
            <div class="card-body">
                <i class="fa-regular fa-calendar-times text-muted display-4 mb-3"></i>
                <h4 class="fw-bold">Belum Ada Kegiatan Tersedia</h4>
                <p class="text-muted">Saat ini belum ada kegiatan aktif yang disetujui. Silakan cek kembali nanti!</p>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($events as $event)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm d-flex flex-column">
                        @if($event->image_path)
                            <img src="{{ asset('storage/' . $event->image_path) }}" class="card-img-top" alt="{{ $event->nama_kegiatan }}" style="height: 180px; object-fit: cover; border-top-left-radius: var(--border-radius); border-top-right-radius: var(--border-radius);">
                        @else
                            <!-- Beautiful Gradient Placeholder -->
                            <div class="card-img-top d-flex align-items-center justify-content-center text-white" style="height: 180px; background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); border-top-left-radius: var(--border-radius); border-top-right-radius: var(--border-radius);">
                                <i class="fa-solid fa-graduation-cap display-4 opacity-50"></i>
                            </div>
                        @endif
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill">
                                    {{ \Carbon\Carbon::parse($event->tanggal)->translatedFormat('d M Y') }}
                                </span>
                                <small class="text-muted"><i class="fa-regular fa-clock me-1"></i> {{ \Carbon\Carbon::parse($event->waktu)->format('H:i') }} WIB</small>
                            </div>
                            <h5 class="card-title fw-bold text-slate-900 mb-2">{{ $event->nama_kegiatan }}</h5>
                            <p class="card-text text-secondary text-sm mb-4 flex-grow-1">
                                {{ Str::limit(strip_tags($event->deskripsi), 100) }}
                            </p>
                            <div class="border-top pt-3 mt-auto">
                                <div class="d-flex justify-content-between align-items-center text-sm mb-3">
                                    <span class="text-muted"><i class="fa-solid fa-location-dot me-1"></i> {{ Str::limit($event->tempat, 25) }}</span>
                                    <span class="fw-semibold text-primary"><i class="fa-solid fa-users me-1"></i> Quota: {{ $event->kuota }}</span>
                                </div>
                                <div class="d-grid">
                                    <a href="{{ route('events.show', $event->id) }}" class="btn btn-outline-primary">Detail Kegiatan</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
