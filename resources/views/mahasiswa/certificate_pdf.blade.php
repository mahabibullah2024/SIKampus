<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sertifikat - {{ $pendaftaran->kegiatan->nama_kegiatan }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }
        body {
            font-family: 'Georgia', Times, serif;
            background-color: #fff;
            color: #1e293b;
            margin: 0;
            padding: 0;
            height: 100vh;
        }
        .certificate-container {
            border: 20px solid #0f172a; /* Slate 900 */
            padding: 30px;
            margin: 20px;
            height: calc(100vh - 100px);
            position: relative;
            background-color: #fafbfd;
        }
        .inner-border {
            border: 2px solid #c5a880; /* Gold */
            height: 100%;
            padding: 40px;
            box-sizing: border-box;
            text-align: center;
        }
        .header {
            margin-top: 10px;
        }
        .header h1 {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            font-size: 38px;
            font-weight: 800;
            letter-spacing: 5px;
            margin: 0;
            color: #0f172a;
        }
        .header h3 {
            font-family: 'Georgia', serif;
            font-size: 18px;
            font-style: italic;
            font-weight: normal;
            color: #c5a880;
            margin: 10px 0 0 0;
            letter-spacing: 2px;
        }
        .content {
            margin-top: 40px;
        }
        .content p {
            font-size: 16px;
            color: #64748b;
            margin: 5px 0;
        }
        .recipient-name {
            font-size: 32px;
            font-weight: bold;
            color: #0f172a;
            border-bottom: 2px solid #e2e8f0;
            display: inline-block;
            padding: 10px 50px 5px 50px;
            margin: 15px 0;
            font-family: 'Georgia', serif;
        }
        .event-title {
            font-size: 22px;
            font-weight: bold;
            color: #6366f1; /* Indigo */
            margin: 15px 0;
            font-family: 'Helvetica Neue', Arial, sans-serif;
        }
        .meta-info {
            font-size: 14px;
            color: #475569;
            margin-top: 20px;
        }
        .footer-section {
            position: absolute;
            bottom: 80px;
            left: 90px;
            right: 90px;
        }
        .signature-block {
            float: left;
            width: 250px;
            text-align: center;
            border-top: 1px solid #cbd5e1;
            padding-top: 10px;
            margin-top: 50px;
        }
        .signature-title {
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
        }
        .verification-block {
            float: right;
            text-align: right;
        }
        .verification-block img {
            border: 1px solid #e2e8f0;
            padding: 3px;
            background-color: #fff;
        }
        .verification-text {
            font-size: 9px;
            color: #94a3b8;
            margin-top: 5px;
            font-family: monospace;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="certificate-container">
        <div class="inner-border">
            <div class="header">
                <h1>SERTIFIKAT</h1>
                <h3>PENGHARGAAN & PARTISIPASI</h3>
            </div>

            <div class="content">
                <p>Sertifikat ini diberikan secara resmi kepada:</p>
                <div class="recipient-name">{{ $pendaftaran->mahasiswa->name }}</div>
                
                <p style="margin-top: 10px;">Atas partisipasi aktifnya sebagai <strong>PESERTA</strong> dalam kegiatan:</p>
                <div class="event-title">"{{ $pendaftaran->kegiatan->nama_kegiatan }}"</div>
                
                <div class="meta-info">
                    Diselenggarakan oleh <strong>{{ $pendaftaran->kegiatan->panitia->name }}</strong><br>
                    Pada tanggal {{ \Carbon\Carbon::parse($pendaftaran->kegiatan->tanggal)->translatedFormat('d F Y') }}
                    di {{ $pendaftaran->kegiatan->tempat }}
                </div>
            </div>

            <div class="footer-section">
                <!-- Signature Block -->
                <div class="signature-block">
                    <strong>{{ $pendaftaran->kegiatan->panitia->name }}</strong>
                    <div class="signature-title">Ketua Penyelenggara</div>
                </div>

                <!-- Verification QR Block -->
                @if($qrCodeBase64)
                    <div class="verification-block">
                        <img src="data:image/png;base64,{{ $qrCodeBase64 }}" width="75" height="75">
                        <div class="verification-text">
                            KODE VERIFIKASI:<br>
                            {{ $pendaftaran->ticket_code }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
