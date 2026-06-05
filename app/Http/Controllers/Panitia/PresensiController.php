<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PresensiController extends Controller
{
    public function index(Request $request)
    {
        $panitiaId = Auth::id();

        // Get approved events managed by this panitia
        $events = Kegiatan::where('panitia_id', $panitiaId)
            ->where('status', 'approved')
            ->orderBy('tanggal', 'desc')
            ->get();

        $selectedEventId = $request->input('kegiatan_id', $events->first()?->id);
        $selectedEvent = $selectedEventId ? Kegiatan::find($selectedEventId) : null;

        return view('panitia.presensi.scan', compact('events', 'selectedEvent'));
    }

    public function scan(Request $request)
    {
        $request->validate([
            'ticket_code' => ['required', 'string'],
            'kegiatan_id' => ['required', 'exists:kegiatans,id'],
        ]);

        $ticketCode = $request->ticket_code;
        $kegiatanId = $request->kegiatan_id;

        // Fetch the registration
        $registration = Pendaftaran::with('mahasiswa', 'kegiatan')
            ->where('ticket_code', $ticketCode)
            ->where('kegiatan_id', $kegiatanId)
            ->first();

        if (!$registration) {
            return response()->json([
                'success' => false,
                'message' => 'Tiket tidak ditemukan atau tidak valid untuk kegiatan ini.',
            ], 404);
        }

        // Authorize: event must belong to current panitia
        if ($registration->kegiatan->panitia_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak berwenang mengelola presensi untuk kegiatan ini.',
            ], 403);
        }

        if ($registration->status_kehadiran === 'present') {
            return response()->json([
                'success' => true,
                'already_present' => true,
                'message' => 'Peserta ' . $registration->mahasiswa->name . ' sudah melakukan presensi sebelumnya pada ' . $registration->waktu_presensi->format('H:i:s'),
                'student_name' => $registration->mahasiswa->name,
                'time' => $registration->waktu_presensi->format('H:i:s'),
            ]);
        }

        // Mark as present
        $now = Carbon::now();
        $registration->status_kehadiran = 'present';
        $registration->waktu_presensi = $now;
        $registration->save();

        return response()->json([
            'success' => true,
            'already_present' => false,
            'message' => 'Presensi berhasil dicatat untuk: ' . $registration->mahasiswa->name,
            'student_name' => $registration->mahasiswa->name,
            'time' => $now->format('H:i:s'),
        ]);
    }
}
