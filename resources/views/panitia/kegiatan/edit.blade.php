@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="fw-bold text-slate-900 mb-1">Edit Kegiatan</h2>
            <p class="text-muted">Perbarui detail kegiatan. Setiap pembaruan akan mengembalikan status kegiatan menjadi pending untuk ditinjau ulang oleh admin.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 col-xl-6">
            <div class="card border-0 shadow-sm p-4">
                <div class="card-body">
                    <form action="{{ route('panitia.kegiatan.update', $kegiatan->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nama_kegiatan" class="form-label fw-semibold text-secondary">Nama Kegiatan / Event</label>
                            <input id="nama_kegiatan" type="text" class="form-control @error('nama_kegiatan') is-invalid @enderror" name="nama_kegiatan" value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}" required>
                            @error('nama_kegiatan')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label fw-semibold text-secondary">Deskripsi Lengkap</label>
                            <textarea id="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" name="deskripsi" rows="5" required style="resize: vertical;">{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="tanggal" class="form-label fw-semibold text-secondary">Tanggal Pelaksanaan</label>
                                <input id="tanggal" type="date" class="form-control @error('tanggal') is-invalid @enderror" name="tanggal" value="{{ old('tanggal', $kegiatan->tanggal) }}" required min="{{ date('Y-m-d') }}">
                                @error('tanggal')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="waktu" class="form-label fw-semibold text-secondary">Waktu Mulai (WIB)</label>
                                <input id="waktu" type="time" class="form-control @error('waktu') is-invalid @enderror" name="waktu" value="{{ old('waktu', $kegiatan->waktu) }}" required>
                                @error('waktu')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-8">
                                <label for="tempat" class="form-label fw-semibold text-secondary">Tempat / Ruangan</label>
                                <input id="tempat" type="text" class="form-control @error('tempat') is-invalid @enderror" name="tempat" value="{{ old('tempat', $kegiatan->tempat) }}" required>
                                @error('tempat')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="kuota" class="form-label fw-semibold text-secondary">Kuota Peserta</label>
                                <input id="kuota" type="number" class="form-control @error('kuota') is-invalid @enderror" name="kuota" value="{{ old('kuota', $kegiatan->kuota) }}" required min="1">
                                @error('kuota')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="image" class="form-label fw-semibold text-secondary">Ganti Poster Kegiatan (Opsional)</label>
                            @if($kegiatan->image_path)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $kegiatan->image_path) }}" class="img-thumbnail" style="max-height: 150px;">
                                </div>
                            @endif
                            <input id="image" type="file" class="form-control @error('image') is-invalid @enderror" name="image" accept="image/*">
                            <span class="form-text text-muted">Format: jpeg, png, jpg. Maksimal 2MB.</span>
                            @error('image')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save me-1"></i> Perbarui & Ajukan Ulang</button>
                            <a href="{{ route('panitia.kegiatan.index') }}" class="btn btn-light border">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
