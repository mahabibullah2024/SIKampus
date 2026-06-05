<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PesertaController extends Controller
{
    public function index(Kegiatan $kegiatan)
    {
        // Authorize
        if ($kegiatan->panitia_id !== Auth::id()) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        $participants = Pendaftaran::with('mahasiswa')
            ->where('kegiatan_id', $kegiatan->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('panitia.peserta.index', compact('kegiatan', 'participants'));
    }

    public function checkInManual(Request $request, Pendaftaran $pendaftaran)
    {
        $kegiatan = $pendaftaran->kegiatan;

        // Authorize
        if ($kegiatan->panitia_id !== Auth::id()) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        if ($pendaftaran->status_kehadiran == 'present') {
            $pendaftaran->status_kehadiran = 'absent';
            $pendaftaran->waktu_presensi = null;
        } else {
            $pendaftaran->status_kehadiran = 'present';
            $pendaftaran->waktu_presensi = Carbon::now();
        }

        $pendaftaran->save();

        return redirect()->back()->with('success', 'Status presensi peserta "' . $pendaftaran->mahasiswa->name . '" berhasil diperbarui.');
    }
}
