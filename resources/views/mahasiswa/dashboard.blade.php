@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold text-slate-900 mb-1">Dashboard Mahasiswa</h2>
            <p class="text-muted">Kelola event yang Anda ikuti, akses tiket QR Code, dan unduh sertifikat kehadiran Anda.</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-primary bg-opacity-10 text-primary rounded p-3 me-3">
                        <i class="fa-solid fa-calendar-check fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 text-uppercase small fw-bold">Event Diikuti</h6>
                        <h3 class="fw-bold mb-0 text-slate-900">{{ $stats['total_registered'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-success bg-opacity-10 text-success rounded p-3 me-3">
                        <i class="fa-solid fa-award fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 text-uppercase small fw-bold">Hadir (Sertifikat)</h6>
                        <h3 class="fw-bold mb-0 text-slate-900">{{ $stats['total_present'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-danger bg-opacity-10 text-danger rounded p-3 me-3">
                        <i class="fa-solid fa-user-xmark fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 text-uppercase small fw-bold">Tidak Hadir</h6>
                        <h3 class="fw-bold mb-0 text-slate-900">{{ $stats['total_absent'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Registered Events -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-slate-900 mb-0">Riwayat Kegiatan Saya</h5>
                    <a href="{{ route('mahasiswa.events.index') }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-calendar-plus me-1"></i> Cari Kegiatan Baru</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Kegiatan</th>
                                    <th>Penyelenggara</th>
                                    <th>Waktu & Tempat</th>
                                    <th>Status Kehadiran</th>
                                    <th class="text-end pe-4">Dokumen / Tiket</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($registrations->isEmpty())
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="fa-regular fa-calendar-times fa-2x mb-3 d-block"></i>
                                            Anda belum mendaftar di kegiatan apapun.
                                        </td>
                                    </tr>
                                @else
                                    @foreach($registrations as $reg)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold text-slate-900">{{ $reg->kegiatan->nama_kegiatan }}</div>
                                                <span class="text-muted small">Terdaftar pada: {{ $reg->created_at->format('d M Y') }}</span>
                                            </td>
                                            <td>{{ $reg->kegiatan->panitia->name }}</td>
                                            <td>
                                                <div>{{ \Carbon\Carbon::parse($reg->kegiatan->tanggal)->translatedFormat('d M Y') }}</div>
                                                <span class="text-muted small">{{ $reg->kegiatan->tempat }}</span>
                                            </td>
                                            <td>
                                                @if($reg->status_kehadiran == 'present')
                                                    <span class="badge badge-approved px-2.5 py-1.5 rounded"><i class="fa-solid fa-circle-check me-1"></i> Hadir</span>
                                                @else
                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary px-2.5 py-1.5 rounded"><i class="fa-solid fa-circle-minus me-1"></i> Belum Hadir</span>
                                                @endif
                                            </td>
                                            <td class="text-end pe-4">
                                                <div class="d-flex justify-content-end gap-2">
                                                    <a href="{{ route('mahasiswa.ticket.show', $reg->id) }}" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-ticket"></i> Lihat Tiket QR</a>
                                                    
                                                    @if($reg->status_kehadiran == 'present')
                                                        <a href="{{ route('mahasiswa.certificate.download', $reg->id) }}" class="btn btn-success btn-sm"><i class="fa-solid fa-award"></i> Unduh Sertifikat</a>
                                                    @else
                                                        <button class="btn btn-outline-secondary btn-sm" disabled><i class="fa-solid fa-award"></i> Sertifikat Terkunci</button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
