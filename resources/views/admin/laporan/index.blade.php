@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-slate-900 mb-1">Laporan Kegiatan & Kehadiran</h2>
            <p class="text-muted mb-0">Analisis statistik kehadiran peserta pada setiap kegiatan kampus yang telah disetujui.</p>
        </div>
        <a href="{{ route('admin.laporan.pdf') }}" class="btn btn-danger shadow-sm"><i class="fa-solid fa-file-pdf me-1"></i> Unduh Laporan (PDF)</a>
    </div>

    <!-- Reports Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="fw-bold text-slate-900 mb-0">Statistik Kehadiran per Event</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Nama Kegiatan</th>
                            <th>Penyelenggara (Panitia)</th>
                            <th>Tanggal Kegiatan</th>
                            <th class="text-center">Kuota</th>
                            <th class="text-center">Terdaftar</th>
                            <th class="text-center">Hadir (Present)</th>
                            <th class="text-center">Alpa (Absent)</th>
                            <th class="text-end pe-4">Rasio Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(empty($reportData) || count($reportData) == 0)
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-file-excel fa-2x mb-3 d-block"></i>
                                    Belum ada data laporan tersedia untuk kegiatan yang disetujui.
                                </td>
                            </tr>
                        @else
                            @foreach($reportData as $row)
                                <tr>
                                    <td class="ps-4 fw-bold text-slate-900">{{ $row['nama'] }}</td>
                                    <td>{{ $row['panitia'] }}</td>
                                    <td>{{ \Carbon\Carbon::parse($row['tanggal'])->translatedFormat('d M Y') }}</td>
                                    <td class="text-center fw-semibold">{{ $row['kuota'] }}</td>
                                    <td class="text-center text-primary fw-bold">{{ $row['registered'] }}</td>
                                    <td class="text-center text-success fw-bold">{{ $row['present'] }}</td>
                                    <td class="text-center text-danger fw-bold">{{ $row['absent'] }}</td>
                                    <td class="text-end pe-4">
                                        <span class="badge bg-opacity-10 px-2.5 py-1.5 rounded-pill fw-bold" 
                                              style="background-color: {{ intval($row['attendance_rate']) > 50 ? '#dcfce7' : '#fee2e2' }}; 
                                                     color: {{ intval($row['attendance_rate']) > 50 ? '#15803d' : '#b91c1c' }};">
                                            {{ $row['attendance_rate'] }}
                                        </span>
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
@endsection
