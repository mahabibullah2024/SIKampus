<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CertificateController extends Controller
{
    public function download(Pendaftaran $pendaftaran)
    {
        // Authorize: registration must belong to user, and status_kehadiran must be 'present'
        if ($pendaftaran->mahasiswa_id !== Auth::id()) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        if ($pendaftaran->status_kehadiran !== 'present') {
            abort(403, 'Sertifikat belum tersedia. Anda harus menghadiri kegiatan terlebih dahulu.');
        }

        $pendaftaran->load('kegiatan.panitia', 'mahasiswa');

        // Generate QR code for verification pointing to the public verification URL
        // We will output it as a PNG image in base64 format for DomPDF to render
        $verificationUrl = route('verify.ticket', ['ticket_code' => $pendaftaran->ticket_code]);
        
        try {
            $qrCodeImage = QrCode::format('png')
                ->size(100)
                ->margin(1)
                ->generate($verificationUrl);
            $qrCodeBase64 = base64_encode($qrCodeImage);
        } catch (\Exception $e) {
            $qrCodeBase64 = null;
        }

        $pdf = Pdf::loadView('mahasiswa.certificate_pdf', compact('pendaftaran', 'qrCodeBase64'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Sertifikat-' . str_replace(' ', '-', $pendaftaran->kegiatan->nama_kegiatan) . '.pdf');
    }
}
