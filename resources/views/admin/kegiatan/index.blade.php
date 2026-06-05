@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-slate-900 mb-1">Approval & Kelola Kegiatan</h2>
            <p class="text-muted mb-0">Tinjau, setujui, tolak, atau hapus kegiatan yang diajukan oleh panitia.</p>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.kegiatan.index') }}" method="GET" class="row g-3">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold text-secondary">Cari Nama Kegiatan</label>
                    <input type="text" name="search" class="form-control" placeholder="Nama kegiatan..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-secondary">Filter Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>PENDING</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>APPROVED</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>REJECTED</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1"><i class="fa-solid fa-magnifying-glass me-1"></i> Filter</button>
                    <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-light border"><i class="fa-solid fa-rotate-left"></i></a>
                </div>
            </form>
        </div>
    </div>

    <!-- Events Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Nama Kegiatan</th>
                            <th>Penyelenggara (Panitia)</th>
                            <th>Waktu & Tempat</th>
                            <th>Kuota / Terdaftar</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($events->isEmpty())
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-calendar-minus fa-2x mb-3 d-block"></i>
                                    Tidak ada kegiatan ditemukan.
                                </td>
                            </tr>
                        @else
                            @foreach($events as $event)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-slate-900">{{ $event->nama_kegiatan }}</div>
                                        <span class="text-muted small">Dibuat: {{ $event->created_at->format('d M Y') }}</span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $event->panitia->name }}</div>
                                        <span class="text-muted small">{{ $event->panitia->email }}</span>
                                    </td>
                                    <td>
                                        <div><i class="fa-regular fa-calendar me-1 text-primary"></i> {{ \Carbon\Carbon::parse($event->tanggal)->translatedFormat('d M Y') }}</div>
                                        <div class="text-muted small"><i class="fa-solid fa-location-dot me-1 text-secondary"></i> {{ $event->tempat }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-slate-900">{{ $event->pendaftarans->count() }} <span class="text-muted font-normal">/ {{ $event->kuota }}</span></div>
                                        <div class="progress mt-1" style="height: 5px; max-width: 100px;">
                                            <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $event->kuota > 0 ? min(($event->pendaftarans->count() / $event->kuota) * 100, 100) : 0 }}%"></div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($event->status == 'pending')
                                            <span class="badge badge-pending px-2.5 py-1.5 rounded text-capitalize">{{ $event->status }}</span>
                                        @elseif($event->status == 'approved')
                                            <span class="badge badge-approved px-2.5 py-1.5 rounded text-capitalize">{{ $event->status }}</span>
                                        @else
                                            <span class="badge badge-rejected px-2.5 py-1.5 rounded text-capitalize">{{ $event->status }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">
                                            @if($event->status == 'pending')
                                                <form action="{{ route('admin.kegiatan.approve', $event->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success btn-sm"><i class="fa-solid fa-check"></i> Setujui</button>
                                                </form>
                                                <form action="{{ route('admin.kegiatan.reject', $event->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-warning btn-sm"><i class="fa-solid fa-xmark"></i> Tolak</button>
                                                </form>
                                            @elseif($event->status == 'rejected')
                                                <form action="{{ route('admin.kegiatan.approve', $event->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-outline-success btn-sm"><i class="fa-solid fa-check"></i> Setujui</button>
                                                </form>
                                            @elseif($event->status == 'approved')
                                                <form action="{{ route('admin.kegiatan.reject', $event->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-outline-warning btn-sm"><i class="fa-solid fa-xmark"></i> Tolak</button>
                                                </form>
                                            @endif
                                            
                                            <form action="{{ route('admin.kegiatan.destroy', $event->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini secara permanen?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm border-0"><i class="fa-solid fa-trash"></i></button>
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
        @if($events->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $events->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
