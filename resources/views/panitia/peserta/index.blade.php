@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="mb-2">
                <a href="{{ route('panitia.kegiatan.index') }}" class="text-decoration-none small fw-bold"><i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Kegiatan</a>
            </div>
            <h2 class="fw-bold text-slate-900 mb-1">Daftar Peserta Kegiatan</h2>
            <h4 class="text-primary fw-semibold">{{ $kegiatan->nama_kegiatan }}</h4>
            <p class="text-muted">Total terdaftar: <strong>{{ $participants->count() }}</strong> / Kuota: <strong>{{ $kegiatan->kuota }}</strong></p>
        </div>
    </div>

    <!-- Participants Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Nama Peserta</th>
                            <th>Email</th>
                            <th>Kode Tiket</th>
                            <th>Status Kehadiran</th>
                            <th>Waktu Presensi</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($participants->isEmpty())
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-users-slash fa-2x mb-3 d-block"></i>
                                    Belum ada peserta yang mendaftar pada kegiatan ini.
                                </td>
                            </tr>
                        @else
                            @foreach($participants as $index => $participant)
                                <tr>
                                    <td class="ps-4">{{ $index + 1 }}</td>
                                    <td>
                                        <div class="fw-bold text-slate-900">{{ $participant->mahasiswa->name }}</div>
                                    </td>
                                    <td>{{ $participant->mahasiswa->email }}</td>
                                    <td>
                                        <code class="px-2 py-1 bg-light text-dark border rounded font-mono">{{ $participant->ticket_code }}</code>
                                    </td>
                                    <td>
                                        @if($participant->status_kehadiran == 'present')
                                            <span class="badge badge-approved px-2.5 py-1.5 rounded"><i class="fa-solid fa-circle-check me-1"></i> Hadir</span>
                                        @else
                                            <span class="badge badge-rejected px-2.5 py-1.5 rounded"><i class="fa-solid fa-circle-xmark me-1"></i> Tidak Hadir</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($participant->waktu_presensi)
                                            {{ \Carbon\Carbon::parse($participant->waktu_presensi)->translatedFormat('d M Y, H:i') }} WIB
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <form action="{{ route('panitia.peserta.checkin', $participant->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @if($participant->status_kehadiran == 'present')
                                                <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-xmark"></i> Batalkan Presensi</button>
                                            @else
                                                <button type="submit" class="btn btn-outline-success btn-sm"><i class="fa-solid fa-check"></i> Tandai Hadir</button>
                                            @endif
                                        </form>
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
