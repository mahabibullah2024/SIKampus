@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-slate-900 mb-1">Kelola Kegiatan Saya</h2>
            <p class="text-muted mb-0">Ajukan kegiatan baru, pantau status persetujuan admin, dan kelola kehadiran peserta.</p>
        </div>
        <a href="{{ route('panitia.kegiatan.create') }}" class="btn btn-primary shadow-sm"><i class="fa-solid fa-plus me-1"></i> Ajukan Kegiatan</a>
    </div>

    <!-- Events List Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Nama Kegiatan</th>
                            <th>Waktu & Tempat</th>
                            <th>Kuota</th>
                            <th>Status Pengajuan</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($events->isEmpty())
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fa-regular fa-calendar-times fa-2x mb-3 d-block"></i>
                                    Belum ada kegiatan yang Anda ajukan. Silakan ajukan kegiatan baru!
                                </td>
                            </tr>
                        @else
                            @foreach($events as $event)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            @if($event->image_path)
                                                <img src="{{ asset('storage/' . $event->image_path) }}" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light text-primary rounded d-flex align-items-center justify-content-center fw-bold me-3" style="width: 50px; height: 50px; border: 1px solid #e2e8f0;">
                                                    <i class="fa-solid fa-graduation-cap"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-bold text-slate-900">{{ $event->nama_kegiatan }}</div>
                                                <span class="text-muted small">Dibuat: {{ $event->created_at->format('d M Y') }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div><i class="fa-regular fa-calendar me-1"></i> {{ \Carbon\Carbon::parse($event->tanggal)->translatedFormat('d M Y') }}</div>
                                        <div class="text-muted small"><i class="fa-solid fa-location-dot me-1"></i> {{ $event->tempat }}</div>
                                    </td>
                                    <td class="fw-semibold">{{ $event->kuota }}</td>
                                    <td>
                                        @if($event->status == 'pending')
                                            <span class="badge badge-pending px-2.5 py-1.5 rounded text-capitalize">{{ $event->status }}</span>
                                            <div class="small text-muted mt-1">Menunggu persetujuan admin</div>
                                        @elseif($event->status == 'approved')
                                            <span class="badge badge-approved px-2.5 py-1.5 rounded text-capitalize">{{ $event->status }}</span>
                                            <div class="small text-muted mt-1">Kegiatan aktif</div>
                                        @else
                                            <span class="badge badge-rejected px-2.5 py-1.5 rounded text-capitalize">{{ $event->status }}</span>
                                            <div class="small text-muted mt-1">Ditolak oleh admin</div>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">
                                            @if($event->status == 'approved')
                                                <a href="{{ route('panitia.peserta.index', $event->id) }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-users"></i> Kelola Peserta</a>
                                            @endif
                                            
                                            <a href="{{ route('panitia.kegiatan.edit', $event->id) }}" class="btn btn-outline-primary btn-sm border-0"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                                            
                                            <form action="{{ route('panitia.kegiatan.destroy', $event->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm border-0"><i class="fa-solid fa-trash"></i> Hapus</button>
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
