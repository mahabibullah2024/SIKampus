@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Back Navigation -->
    <div class="mb-4">
        <a href="{{ route('mahasiswa.dashboard') }}" class="text-decoration-none small fw-bold"><i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard Saya</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <!-- Ticket Card Container -->
            <div class="card border-0 shadow-lg overflow-hidden p-0 mb-4" style="border-radius: var(--border-radius);">
                <!-- Ticket Header -->
                <div class="bg-indigo text-white p-4 text-center" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);">
                    <i class="fa-solid fa-ticket fa-3x mb-2 text-white-50"></i>
                    <h4 class="fw-bold mb-1">TIKET KEGIATAN KAMPUS</h4>
                    <p class="mb-0 opacity-75 small">Sistem Informasi Kegiatan Kampus (SIKampus)</p>
                </div>
                
                <!-- Ticket Body -->
                <div class="card-body p-4 text-center">
                    <span class="text-muted small d-block mb-1">Nama Mahasiswa:</span>
                    <h5 class="fw-bold text-slate-900 mb-4">{{ $pendaftaran->mahasiswa->name }}</h5>
                    
                    <!-- Event Title & Info -->
                    <div class="p-3 bg-light rounded mb-4 text-start">
                        <div class="small text-muted mb-1"><i class="fa-solid fa-graduation-cap"></i> Nama Kegiatan:</div>
                        <div class="fw-bold text-slate-900 mb-3" style="font-size: 1.1rem;">{{ $pendaftaran->kegiatan->nama_kegiatan }}</div>
                        
                        <div class="row g-2 text-muted small border-top pt-2">
                            <div class="col-6">
                                <span class="d-block text-xs">Tanggal:</span>
                                <strong class="text-dark">{{ \Carbon\Carbon::parse($pendaftaran->kegiatan->tanggal)->translatedFormat('d M Y') }}</strong>
                            </div>
                            <div class="col-6">
                                <span class="d-block text-xs">Waktu:</span>
                                <strong class="text-dark">{{ \Carbon\Carbon::parse($pendaftaran->kegiatan->waktu)->format('H:i') }} WIB</strong>
                            </div>
                            <div class="col-12 mt-2">
                                <span class="d-block text-xs">Tempat:</span>
                                <strong class="text-dark">{{ $pendaftaran->kegiatan->tempat }}</strong>
                            </div>
                        </div>
                    </div>

                    <!-- QR Code Section -->
                    <div class="qr-section mb-4 p-3 border rounded d-inline-block bg-white shadow-sm">
                        {!! QrCode::size(180)->margin(1)->generate($pendaftaran->ticket_code) !!}
                        <div class="mt-2">
                            <code class="px-2.5 py-1 bg-light border text-dark font-mono font-bold">{{ $pendaftaran->ticket_code }}</code>
                        </div>
                    </div>
                    
                    <p class="text-muted small mb-0">
                        Tunjukkan QR Code ini kepada panitia saat menghadiri acara untuk melakukan presensi kehadiran.
                    </p>
                </div>
                
                <!-- Ticket Footer (Dotted divider design) -->
                <div class="card-footer bg-light text-center py-3 border-top border-2 border-dashed">
                    <button onclick="window.print()" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-print"></i> Cetak Tiket</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
