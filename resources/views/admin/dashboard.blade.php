@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold text-slate-900 mb-1">Dashboard Admin</h2>
            <p class="text-muted">Pantau data pengguna, kegiatan, pendaftaran, serta berikan persetujuan event baru.</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-5">
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-primary bg-opacity-10 text-primary rounded p-3 me-3">
                        <i class="fa-solid fa-users fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 text-uppercase small fw-bold">Total Pengguna</h6>
                        <h3 class="fw-bold mb-0 text-slate-900">{{ $stats['total_users'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-success bg-opacity-10 text-success rounded p-3 me-3">
                        <i class="fa-solid fa-calendar-days fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 text-uppercase small fw-bold">Total Kegiatan</h6>
                        <h3 class="fw-bold mb-0 text-slate-900">{{ $stats['total_events'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-warning bg-opacity-10 text-warning rounded p-3 me-3">
                        <i class="fa-solid fa-hourglass-half fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 text-uppercase small fw-bold">Menunggu Approval</h6>
                        <h3 class="fw-bold mb-0 text-slate-900">{{ $stats['events_pending'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-info bg-opacity-10 text-info rounded p-3 me-3">
                        <i class="fa-solid fa-signature fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 text-uppercase small fw-bold">Pendaftaran Event</h6>
                        <h3 class="fw-bold mb-0 text-slate-900">{{ $stats['total_registrations'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Approval Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-slate-900 mb-0">Pengajuan Kegiatan Baru</h5>
                    <span class="badge bg-warning text-dark">{{ $pendingEvents->count() }} Pengajuan</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Nama Kegiatan</th>
                                    <th>Panitia</th>
                                    <th>Waktu & Tempat</th>
                                    <th>Kuota</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($pendingEvents->isEmpty())
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="fa-regular fa-bell-slash fa-2x mb-3 d-block text-secondary"></i>
                                            Tidak ada pengajuan kegiatan baru saat ini.
                                        </td>
                                    </tr>
                                @else
                                    @foreach($pendingEvents as $event)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold text-slate-900">{{ $event->nama_kegiatan }}</div>
                                                <span class="text-muted small">Dibuat: {{ $event->created_at->format('d M Y') }}</span>
                                            </td>
                                            <td>
                                                <div class="fw-medium">{{ $event->panitia->name }}</div>
                                                <span class="text-muted small">{{ $event->panitia->email }}</span>
                                            </td>
                                            <td>
                                                <div><i class="fa-regular fa-calendar me-1"></i> {{ \Carbon\Carbon::parse($event->tanggal)->translatedFormat('d M Y') }}</div>
                                                <div class="text-muted small"><i class="fa-solid fa-location-dot me-1"></i> {{ $event->tempat }}</div>
                                            </td>
                                            <td class="fw-semibold">{{ $event->kuota }}</td>
                                            <td>
                                                <span class="badge badge-pending px-2.5 py-1.5 rounded text-capitalize">{{ $event->status }}</span>
                                            </td>
                                            <td class="text-end pe-4">
                                                <div class="d-flex justify-content-end gap-2">
                                                    <form action="{{ route('admin.kegiatan.approve', $event->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-success btn-sm"><i class="fa-solid fa-check"></i> Setujui</button>
                                                    </form>
                                                    <form action="{{ route('admin.kegiatan.reject', $event->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-xmark"></i> Tolak</button>
                                                    </form>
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
