@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold text-slate-900 mb-1">Dashboard Panitia</h2>
            <p class="text-muted">Kelola kegiatan Anda, catat kehadiran peserta dengan QR Code, dan lihat statistik pendaftaran.</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-5">
        <div class="col-md-4 col-lg-2.4">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-primary bg-opacity-10 text-primary rounded p-3 me-3">
                        <i class="fa-solid fa-calendar-days fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 text-uppercase small fw-bold">Total Event</h6>
                        <h3 class="fw-bold mb-0 text-slate-900">{{ $stats['total_events'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2.4">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-success bg-opacity-10 text-success rounded p-3 me-3">
                        <i class="fa-solid fa-calendar-check fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 text-uppercase small fw-bold">Disetujui</h6>
                        <h3 class="fw-bold mb-0 text-slate-900">{{ $stats['events_approved'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2.4">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-warning bg-opacity-10 text-warning rounded p-3 me-3">
                        <i class="fa-solid fa-hourglass-half fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 text-uppercase small fw-bold">Menunggu</h6>
                        <h3 class="fw-bold mb-0 text-slate-900">{{ $stats['events_pending'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-2.4">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-info bg-opacity-10 text-info rounded p-3 me-3">
                        <i class="fa-solid fa-user-tag fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 text-uppercase small fw-bold">Pendaftar</h6>
                        <h3 class="fw-bold mb-0 text-slate-900">{{ $stats['total_registered'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-2.4">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-secondary bg-opacity-10 text-dark rounded p-3 me-3">
                        <i class="fa-solid fa-clipboard-user fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 text-uppercase small fw-bold">Kehadiran (Hadir)</h6>
                        <h3 class="fw-bold mb-0 text-slate-900">{{ $stats['total_present'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Sections -->
    <div class="row g-4">
        <!-- Quick actions -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold text-slate-900 mb-0">Menu Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-3">
                        <a href="{{ route('panitia.kegiatan.create') }}" class="btn btn-primary btn-lg shadow-sm py-3 text-start">
                            <i class="fa-solid fa-calendar-plus me-2"></i> Ajukan Kegiatan Baru
                        </a>
                        <a href="{{ route('panitia.presensi.index') }}" class="btn btn-dark btn-lg shadow-sm py-3 text-start">
                            <i class="fa-solid fa-qrcode me-2"></i> Mulai Scanner QR Presensi
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent events table -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold text-slate-900 mb-0">Daftar Kegiatan Terbaru</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Nama Kegiatan</th>
                                    <th>Waktu & Tempat</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($recentEvents->isEmpty())
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            Belum ada kegiatan yang Anda buat.
                                        </td>
                                    </tr>
                                @else
                                    @foreach($recentEvents as $event)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold text-slate-900">{{ $event->nama_kegiatan }}</div>
                                                <span class="text-muted small">Kuota: {{ $event->kuota }}</span>
                                            </td>
                                            <td>
                                                <div>{{ \Carbon\Carbon::parse($event->tanggal)->translatedFormat('d M Y') }}</div>
                                                <span class="text-muted small">{{ $event->tempat }}</span>
                                            </td>
                                            <td>
                                                @if($event->status == 'pending')
                                                    <span class="badge badge-pending px-2 py-1 rounded text-capitalize">{{ $event->status }}</span>
                                                @elseif($event->status == 'approved')
                                                    <span class="badge badge-approved px-2 py-1 rounded text-capitalize">{{ $event->status }}</span>
                                                @else
                                                    <span class="badge badge-rejected px-2 py-1 rounded text-capitalize">{{ $event->status }}</span>
                                                @endif
                                            </td>
                                            <td class="text-end pe-4">
                                                @if($event->status == 'approved')
                                                    <a href="{{ route('panitia.peserta.index', $event->id) }}" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-users"></i> Peserta</a>
                                                @endif
                                                <a href="{{ route('panitia.kegiatan.edit', $event->id) }}" class="btn btn-outline-secondary btn-sm border-0"><i class="fa-solid fa-edit"></i> Edit</a>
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
