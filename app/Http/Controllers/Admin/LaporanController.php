<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        $events = Kegiatan::with(['panitia', 'pendaftarans'])
            ->where('status', 'approved')
            ->orderBy('tanggal', 'desc')
            ->get();

        $reportData = $events->map(function ($event) {
            $totalRegistered = $event->pendaftarans->count();
            $totalPresent = $event->pendaftarans->where('status_kehadiran', 'present')->count();
            
            return [
                'id' => $event->id,
                'nama' => $event->nama_kegiatan,
                'panitia' => $event->panitia->name,
                'tanggal' => $event->tanggal,
                'kuota' => $event->kuota,
                'registered' => $totalRegistered,
                'present' => $totalPresent,
                'absent' => $totalRegistered - $totalPresent,
                'attendance_rate' => $totalRegistered > 0 ? round(($totalPresent / $totalRegistered) * 100, 1) . '%' : '0%',
            ];
        });

        return view('admin.laporan.index', compact('reportData'));
    }

    public function exportPdf()
    {
        $events = Kegiatan::with(['panitia', 'pendaftarans'])
            ->where('status', 'approved')
            ->orderBy('tanggal', 'desc')
            ->get();

        $reportData = $events->map(function ($event) {
            $totalRegistered = $event->pendaftarans->count();
            $totalPresent = $event->pendaftarans->where('status_kehadiran', 'present')->count();
            
            return [
                'nama' => $event->nama_kegiatan,
                'panitia' => $event->panitia->name,
                'tanggal' => $event->tanggal,
                'kuota' => $event->kuota,
                'registered' => $totalRegistered,
                'present' => $totalPresent,
                'attendance_rate' => $totalRegistered > 0 ? round(($totalPresent / $totalRegistered) * 100, 1) . '%' : '0%',
            ];
        });

        $pdf = Pdf::loadView('admin.laporan.pdf', compact('reportData'));
        return $pdf->download('laporan-kegiatan-sikampus.pdf');
    }
}
