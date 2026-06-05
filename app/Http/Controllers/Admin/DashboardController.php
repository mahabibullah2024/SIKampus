<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Kegiatan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_mahasiswa' => User::role('mahasiswa')->count(),
            'total_panitia' => User::role('panitia')->count(),
            'total_events' => Kegiatan::count(),
            'events_approved' => Kegiatan::where('status', 'approved')->count(),
            'events_pending' => Kegiatan::where('status', 'pending')->count(),
            'total_registrations' => Pendaftaran::count(),
        ];

        $pendingEvents = Kegiatan::with('panitia')
            ->where('status', 'pending')
            ->orderBy('tanggal', 'asc')
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingEvents'));
    }
}
