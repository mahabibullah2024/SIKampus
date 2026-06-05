<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class KegiatanApprovalController extends Controller
{
    public function index(Request $request)
    {
        $query = Kegiatan::with('panitia', 'pendaftarans');

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nama_kegiatan', 'like', "%{$search}%");
        }

        $events = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('admin.kegiatan.index', compact('events'));
    }

    public function approve(Kegiatan $kegiatan)
    {
        $kegiatan->status = 'approved';
        $kegiatan->save();

        return redirect()->back()->with('success', 'Kegiatan "' . $kegiatan->nama_kegiatan . '" berhasil disetujui.');
    }

    public function reject(Kegiatan $kegiatan)
    {
        $kegiatan->status = 'rejected';
        $kegiatan->save();

        return redirect()->back()->with('success', 'Kegiatan "' . $kegiatan->nama_kegiatan . '" ditolak.');
    }

    public function destroy(Kegiatan $kegiatan)
    {
        $kegiatan->delete();
        return redirect()->back()->with('success', 'Kegiatan berhasil dihapus.');
    }
}
