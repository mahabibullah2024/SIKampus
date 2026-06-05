<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class VerifyTicketController extends Controller
{
    public function verify($ticket_code)
    {
        $registration = Pendaftaran::with('mahasiswa', 'kegiatan.panitia')
            ->where('ticket_code', $ticket_code)
            ->first();

        return view('verify_ticket', compact('registration'));
    }
}
