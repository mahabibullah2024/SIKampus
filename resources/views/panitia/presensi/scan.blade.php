@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="fw-bold text-slate-900 mb-1">Presensi QR Scanner</h2>
            <p class="text-muted">Pilih kegiatan, izinkan akses kamera, dan scan QR Code tiket mahasiswa untuk pencatatan kehadiran instan.</p>
        </div>
    </div>

    <div class="row g-4">
        <!-- Event selector and Scanner card -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-4 mb-4">
                <div class="card-body">
                    <div class="mb-4">
                        <label for="eventSelector" class="form-label fw-bold text-slate-900">Pilih Kegiatan Aktif</label>
                        <form action="{{ route('panitia.presensi.index') }}" method="GET" id="eventForm">
                            <select id="eventSelector" name="kegiatan_id" class="form-select form-select-lg" onchange="document.getElementById('eventForm').submit();">
                                <option value="" disabled {{ !$selectedEvent ? 'selected' : '' }}>-- Pilih Kegiatan --</option>
                                @foreach($events as $event)
                                    <option value="{{ $event->id }}" {{ $selectedEvent && $selectedEvent->id == $event->id ? 'selected' : '' }}>
                                        {{ $event->nama_kegiatan }} ({{ \Carbon\Carbon::parse($event->tanggal)->format('d M Y') }})
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>

                    @if($selectedEvent)
                        <div class="text-center py-2 border-top border-bottom mb-4 bg-light rounded">
                            <span class="small fw-bold text-secondary">Target Kegiatan:</span>
                            <div class="fw-bold text-primary mb-1">{{ $selectedEvent->nama_kegiatan }}</div>
                            <span class="small text-muted"><i class="fa-solid fa-location-dot"></i> {{ $selectedEvent->tempat }}</span>
                        </div>

                        <!-- Scanner container -->
                        <div class="scanner-container position-relative bg-dark rounded overflow-hidden p-2" style="aspect-ratio: 4/3; max-width: 450px; margin: 0 auto;">
                            <div id="reader" style="width: 100%; border: none;"></div>
                            <div class="position-absolute top-50 start-50 translate-middle pointer-events-none d-flex flex-column align-items-center opacity-25" id="scannerPlaceholder">
                                <i class="fa-solid fa-qrcode fa-5x text-white mb-2"></i>
                                <span class="text-white small">Menunggu Kamera...</span>
                            </div>
                        </div>

                        <div class="text-center mt-3">
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                                <i class="fa-solid fa-circle-notch fa-spin me-2"></i> Scanner Siap Pindai
                            </span>
                        </div>
                    @else
                        <div class="alert alert-warning border-0" role="alert">
                            <i class="fa-solid fa-circle-exclamation me-2"></i> Anda belum memiliki kegiatan aktif yang disetujui untuk dipindai. Silakan ajukan kegiatan baru.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Scan results panel -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100 p-4">
                <div class="card-header bg-white border-0 p-0 mb-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-slate-900 mb-0">Hasil Pemindaian Terbaru</h5>
                    <button type="button" class="btn btn-sm btn-outline-secondary border-0" onclick="clearResults()"><i class="fa-solid fa-trash-can"></i> Bersihkan</button>
                </div>
                <div class="card-body p-0 d-flex flex-column h-100" style="min-height: 350px;">
                    <!-- Logs list -->
                    <div id="scanLogs" class="overflow-auto flex-grow-1 p-2 bg-light rounded" style="max-height: 400px;">
                        <div class="text-center py-5 text-muted" id="noLogsMsg">
                            <i class="fa-regular fa-folder-open fa-2x mb-2 d-block"></i>
                            Pindai tiket untuk melihat status kehadiran di sini.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($selectedEvent)
<!-- HTML5 QR Code Scanner Library via CDN -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    // Audio synthesis setup for premium sound feedback
    function playBeep(success) {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            
            osc.type = 'sine';
            osc.frequency.setValueAtTime(success ? 880 : 330, ctx.currentTime); // High pitch for success, low for error
            
            gain.gain.setValueAtTime(0.1, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.3);
            
            osc.connect(gain);
            gain.connect(ctx.destination);
            
            osc.start();
            osc.stop(ctx.currentTime + 0.3);
        } catch (e) {
            console.error('Audio beep failed', e);
        }
    }

    // Text to speech greeting
    function speakSuccess(name) {
        if ('speechSynthesis' in window) {
            const utterance = new SpeechSynthesisUtterance("Presensi sukses, " + name);
            utterance.lang = 'id-ID';
            utterance.rate = 1.0;
            window.speechSynthesis.speak(utterance);
        }
    }

    let html5QrcodeScanner = null;
    let isProcessing = false;

    document.addEventListener("DOMContentLoaded", function() {
        // Initialize scanner
        html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", 
            { 
                fps: 10, 
                qrbox: { width: 250, height: 250 },
                aspectRatio: 1.333334
            },
            /* verbose= */ false
        );

        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
        
        // Hide placeholder when scanner loads
        setTimeout(() => {
            const placeholder = document.getElementById("scannerPlaceholder");
            if (placeholder) placeholder.style.display = "none";
        }, 1500);
    });

    function onScanSuccess(decodedText, decodedResult) {
        if (isProcessing) return;
        isProcessing = true;

        // Visual flash overlay
        const readerEl = document.getElementById('reader');
        readerEl.style.opacity = '0.5';
        setTimeout(() => { readerEl.style.opacity = '1'; }, 150);

        const kegiatanId = "{{ $selectedEvent->id }}";
        
        // Remove empty state message
        const noLogsMsg = document.getElementById('noLogsMsg');
        if (noLogsMsg) noLogsMsg.remove();

        const logsContainer = document.getElementById('scanLogs');

        // Call scan endpoint via AJAX
        axios.post("{{ route('panitia.presensi.scan') }}", {
            ticket_code: decodedText,
            kegiatan_id: kegiatanId
        })
        .then(response => {
            const data = response.data;
            playBeep(true);
            speakSuccess(data.student_name);

            const alertClass = data.already_present ? 'alert-warning' : 'alert-success';
            const statusLabel = data.already_present ? 'Sudah Hadir Sebelumnya' : 'Presensi Berhasil';
            const icon = data.already_present ? 'fa-solid fa-triangle-exclamation' : 'fa-solid fa-circle-check';

            const logHtml = `
                <div class="alert ${alertClass} border-0 shadow-sm mb-2 fade show p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="badge ${data.already_present ? 'bg-warning text-dark' : 'bg-success text-white'} mb-2 text-xs">
                                <i class="${icon} me-1"></i> ${statusLabel}
                            </span>
                            <h6 class="fw-bold text-slate-900 mb-1">${data.student_name}</h6>
                            <small class="text-secondary d-block">Tiket: <code>${decodedText}</code></small>
                        </div>
                        <span class="badge bg-light text-dark font-mono">${data.time}</span>
                    </div>
                </div>
            `;
            logsContainer.insertAdjacentHTML('afterbegin', logHtml);
        })
        .catch(error => {
            playBeep(false);
            const errMsg = error.response && error.response.data && error.response.data.message 
                ? error.response.data.message 
                : 'Terjadi kesalahan sistem.';

            const logHtml = `
                <div class="alert alert-danger border-0 shadow-sm mb-2 fade show p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="badge bg-danger text-white mb-2 text-xs">
                                <i class="fa-solid fa-circle-xmark me-1"></i> Gagal Pindai
                            </span>
                            <h6 class="fw-bold text-slate-900 mb-1">${errMsg}</h6>
                            <small class="text-secondary">Kode: <code>${decodedText}</code></small>
                        </div>
                        <span class="badge bg-light text-dark font-mono">${new Date().toLocaleTimeString('id-ID')}</span>
                    </div>
                </div>
            `;
            logsContainer.insertAdjacentHTML('afterbegin', logHtml);
        })
        .finally(() => {
            // Wait 2.5 seconds before scanning the next code to prevent duplicate/spam scans
            setTimeout(() => {
                isProcessing = false;
            }, 2500);
        });
    }

    function onScanFailure(error) {
        // Silent failures since scanner fails constantly searching for code in empty frames
    }

    function clearResults() {
        const logsContainer = document.getElementById('scanLogs');
        logsContainer.innerHTML = `
            <div class="text-center py-5 text-muted" id="noLogsMsg">
                <i class="fa-regular fa-folder-open fa-2x mb-2 d-block"></i>
                Pindai tiket untuk melihat status kehadiran di sini.
            </div>
        `;
    }
</script>
@endif
@endsection
