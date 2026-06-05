<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $panitiaId = Auth::id();

        $stats = [
            'total_events' => Kegiatan::where('panitia_id', $panitiaId)->count(),
            'events_approved' => Kegiatan::where('panitia_id', $panitiaId)->where('status', 'approved')->count(),
            'events_pending' => Kegiatan::where('panitia_id', $panitiaId)->where('status', 'pending')->count(),
            'events_rejected' => Kegiatan::where('panitia_id', $panitiaId)->where('status', 'rejected')->count(),
            'total_registered' => Pendaftaran::whereHas('kegiatan', function($q) use ($panitiaId) {
                $q->where('panitia_id', $panitiaId);
            })->count(),
            'total_present' => Pendaftaran::whereHas('kegiatan', function($q) use ($panitiaId) {
                $q->where('panitia_id', $panitiaId);
            })->where('status_kehadiran', 'present')->count(),
        ];

        $recentEvents = Kegiatan::where('panitia_id', $panitiaId)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('panitia.dashboard', compact('stats', 'recentEvents'));
    }
}
