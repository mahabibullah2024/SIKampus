<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $mahasiswaId = Auth::id();

        $stats = [
            'total_registered' => Pendaftaran::where('mahasiswa_id', $mahasiswaId)->count(),
            'total_present' => Pendaftaran::where('mahasiswa_id', $mahasiswaId)->where('status_kehadiran', 'present')->count(),
            'total_absent' => Pendaftaran::where('mahasiswa_id', $mahasiswaId)->where('status_kehadiran', 'absent')->count(),
        ];

        // Fetch registered events with event details
        $registrations = Pendaftaran::with('kegiatan.panitia')
            ->where('mahasiswa_id', $mahasiswaId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('mahasiswa.dashboard', compact('stats', 'registrations'));
    }
}
