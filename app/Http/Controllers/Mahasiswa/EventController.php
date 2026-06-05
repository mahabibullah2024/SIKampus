<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Kegiatan::where('status', 'approved')->with('panitia', 'pendaftarans');

        if ($request->has('search') && $request->search != '') {
            $query->where('nama_kegiatan', 'like', "%{$request->search}%")
                  ->orWhere('tempat', 'like', "%{$request->search}%");
        }

        $events = $query->orderBy('tanggal', 'asc')->paginate(9)->withQueryString();

        return view('mahasiswa.events.index', compact('events'));
    }

    public function show(Kegiatan $kegiatan)
    {
        // Only allow viewing approved events
        if ($kegiatan->status !== 'approved') {
            abort(404);
        }

        $kegiatan->load('panitia', 'pendaftarans');

        $isRegistered = false;
        $registration = null;

        if (Auth::check()) {
            $registration = Pendaftaran::where('kegiatan_id', $kegiatan->id)
                ->where('mahasiswa_id', Auth::id())
                ->first();
            $isRegistered = !is_null($registration);
        }

        $registeredCount = $kegiatan->pendaftarans->count();
        $isFull = $registeredCount >= $kegiatan->kuota;

        return view('mahasiswa.events.show', compact('kegiatan', 'isRegistered', 'registration', 'isFull', 'registeredCount'));
    }

    public function register(Request $request, Kegiatan $kegiatan)
    {
        // Only allow registering for approved events
        if ($kegiatan->status !== 'approved') {
            abort(403, 'Aksi tidak diizinkan.');
        }

        $mahasiswaId = Auth::id();

        // Check if already registered
        $existing = Pendaftaran::where('kegiatan_id', $kegiatan->id)
            ->where('mahasiswa_id', $mahasiswaId)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Anda sudah terdaftar dalam kegiatan ini.');
        }

        // Check quota
        $registeredCount = Pendaftaran::where('kegiatan_id', $kegiatan->id)->count();
        if ($registeredCount >= $kegiatan->kuota) {
            return redirect()->back()->with('error', 'Pendaftaran gagal, kuota kegiatan sudah penuh.');
        }

        // Register
        Pendaftaran::create([
            'kegiatan_id' => $kegiatan->id,
            'mahasiswa_id' => $mahasiswaId,
            'status_kehadiran' => 'absent',
            'ticket_code' => 'TKT-' . Str::upper(Str::random(8)),
        ]);

        return redirect()->route('mahasiswa.dashboard')->with('success', 'Pendaftaran kegiatan berhasil! Tiket Anda telah dibuat.');
    }
}
