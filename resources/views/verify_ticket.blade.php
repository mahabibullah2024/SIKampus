@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card border-0 shadow-lg p-0 overflow-hidden" style="border-radius: var(--border-radius);">
                
                @if($registration)
                    <!-- Success Header -->
                    <div class="bg-success text-white p-4 text-center">
                        <i class="fa-solid fa-circle-check fa-4x mb-3 text-white-50"></i>
                        <h4 class="fw-bold mb-1">SERTIFIKAT ASLI TERVERIFIKASI</h4>
                        <p class="mb-0 opacity-75 small">Sistem Informasi Kegiatan Kampus (SIKampus)</p>
                    </div>

                    <!-- Verification Details -->
                    <div class="card-body p-4 p-md-5">
                        <div class="alert alert-success border-0 text-center mb-4" role="alert" style="border-radius: 8px;">
                            <i class="fa-solid fa-shield-halved me-2"></i> Dokumen ini adalah sertifikat kehadiran resmi yang diterbitkan secara elektronik oleh SIKampus.
                        </div>

                        <div class="table-responsive">
                            <table class="table table-borderless align-middle mb-0">
                                <tbody>
                                    <tr class="border-bottom">
                                        <td class="text-muted py-3" width="35%">Nama Mahasiswa</td>
                                        <td class="fw-bold text-slate-900 py-3">{{ $registration->mahasiswa->name }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted py-3">Nama Kegiatan</td>
                                        <td class="fw-bold text-primary py-3" style="font-size: 1.05rem;">{{ $registration->kegiatan->nama_kegiatan }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted py-3">Penyelenggara</td>
                                        <td class="fw-semibold py-3">{{ $registration->kegiatan->panitia->name }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted py-3">Tanggal Kegiatan</td>
                                        <td class="py-3">{{ \Carbon\Carbon::parse($registration->kegiatan->tanggal)->translatedFormat('d F Y') }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted py-3">Status Kehadiran</td>
                                        <td class="py-3">
                                            @if($registration->status_kehadiran == 'present')
                                                <span class="badge bg-success text-white px-2.5 py-1.5 rounded"><i class="fa-solid fa-circle-check me-1"></i> Hadir (Terverifikasi)</span>
                                            @else
                                                <span class="badge bg-danger text-white px-2.5 py-1.5 rounded"><i class="fa-solid fa-circle-xmark me-1"></i> Tidak Hadir</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @if($registration->waktu_presensi)
                                        <tr class="border-bottom">
                                            <td class="text-muted py-3">Waktu Presensi</td>
                                            <td class="py-3 font-mono">{{ \Carbon\Carbon::parse($registration->waktu_presensi)->translatedFormat('d M Y, H:i:s') }} WIB</td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td class="text-muted py-3">Kode Tiket / Sertifikat</td>
                                        <td class="py-3"><code class="font-mono text-dark fw-bold">{{ $registration->ticket_code }}</code></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    <!-- Failure Header -->
                    <div class="bg-danger text-white p-4 text-center">
                        <i class="fa-solid fa-triangle-exclamation fa-4x mb-3 text-white-50"></i>
                        <h4 class="fw-bold mb-1">SERTIFIKAT TIDAK VALID</h4>
                        <p class="mb-0 opacity-75 small">Sistem Informasi Kegiatan Kampus (SIKampus)</p>
                    </div>

                    <!-- Failure Details -->
                    <div class="card-body p-4 p-md-5 text-center">
                        <div class="alert alert-danger border-0 mb-4" role="alert" style="border-radius: 8px;">
                            <i class="fa-solid fa-circle-exclamation me-2"></i> Kode sertifikat yang Anda masukkan atau pindai tidak terdaftar di sistem kami.
                        </div>
                        <p class="text-muted mb-4">
                            Mohon pastikan kembali kode sertifikat atau QR Code yang discan berasal dari dokumen resmi SIKampus yang sah.
                        </p>
                        <a href="{{ route('welcome') }}" class="btn btn-primary"><i class="fa-solid fa-house me-1"></i> Kembali ke Beranda</a>
                    </div>
                @endif
                
                <div class="card-footer bg-light text-center py-3 text-muted small">
                    SIKampus &copy; {{ date('Y') }} - Universitas Kampus Mandiri
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
