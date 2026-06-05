<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function show(Pendaftaran $pendaftaran)
    {
        // Authorize
        if ($pendaftaran->mahasiswa_id !== Auth::id()) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        $pendaftaran->load('kegiatan.panitia');

        return view('mahasiswa.ticket', compact('pendaftaran'));
    }
}
