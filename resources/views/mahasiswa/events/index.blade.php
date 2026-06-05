@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-slate-900 mb-1">Daftar Kegiatan Kampus</h2>
            <p class="text-muted mb-0">Temukan dan daftarkan diri Anda pada kegiatan akademik maupun non-akademik di kampus.</p>
        </div>
    </div>

    <!-- Search Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('mahasiswa.events.index') }}" method="GET" class="row g-3">
                <div class="col-md-9">
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama kegiatan atau tempat pelaksanaan..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3 d-grid">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-search me-1"></i> Cari Event</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Event Grid -->
    @if($events->isEmpty())
        <div class="card border-0 text-center py-5 shadow-sm">
            <div class="card-body">
                <i class="fa-solid fa-calendar-minus text-muted display-4 mb-3"></i>
                <h4 class="fw-bold">Tidak Ada Kegiatan</h4>
                <p class="text-muted">Tidak ada kegiatan aktif yang cocok dengan kriteria pencarian Anda.</p>
                <a href="{{ route('mahasiswa.events.index') }}" class="btn btn-primary">Lihat Semua Event</a>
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
                                {{ Str::limit(strip_tags($event->deskripsi), 90) }}
                            </p>
                            <div class="border-top pt-3 mt-auto">
                                <div class="d-flex justify-content-between align-items-center text-sm mb-3">
                                    <span class="text-muted"><i class="fa-solid fa-location-dot me-1"></i> {{ Str::limit($event->tempat, 25) }}</span>
                                    <span class="fw-semibold text-primary"><i class="fa-solid fa-users me-1"></i> Kuota: {{ $event->kuota }}</span>
                                </div>
                                <div class="d-grid">
                                    <a href="{{ route('events.show', $event->id) }}" class="btn btn-outline-primary">Lihat Detail & Daftar</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($events->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {{ $events->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
