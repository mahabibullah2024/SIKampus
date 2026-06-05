<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KegiatanController extends Controller
{
    public function index()
    {
        $events = Kegiatan::where('panitia_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('panitia.kegiatan.index', compact('events'));
    }

    public function create()
    {
        return view('panitia.kegiatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'waktu' => ['required'],
            'tempat' => ['required', 'string', 'max:255'],
            'kuota' => ['required', 'integer', 'min:1'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('events', 'public');
        }

        Kegiatan::create([
            'nama_kegiatan' => $request->nama_kegiatan,
            'deskripsi' => $request->deskripsi,
            'tanggal' => $request->tanggal,
            'waktu' => $request->waktu,
            'tempat' => $request->tempat,
            'kuota' => $request->kuota,
            'panitia_id' => Auth::id(),
            'image_path' => $imagePath,
            'status' => 'pending',
        ]);

        return redirect()->route('panitia.kegiatan.index')->with('success', 'Kegiatan berhasil diajukan dan sedang menunggu persetujuan admin.');
    }

    public function edit(Kegiatan $kegiatan)
    {
        // Authorize
        if ($kegiatan->panitia_id !== Auth::id()) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        return view('panitia.kegiatan.edit', compact('kegiatan'));
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        // Authorize
        if ($kegiatan->panitia_id !== Auth::id()) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        $request->validate([
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'waktu' => ['required'],
            'tempat' => ['required', 'string', 'max:255'],
            'kuota' => ['required', 'integer', 'min:1'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($kegiatan->image_path) {
                Storage::disk('public')->delete($kegiatan->image_path);
            }
            $kegiatan->image_path = $request->file('image')->store('events', 'public');
        }

        $kegiatan->nama_kegiatan = $request->nama_kegiatan;
        $kegiatan->deskripsi = $request->deskripsi;
        $kegiatan->tanggal = $request->tanggal;
        $kegiatan->waktu = $request->waktu;
        $kegiatan->tempat = $request->tempat;
        $kegiatan->kuota = $request->kuota;
        
        // Reset status to pending so admin re-approves the edit
        $kegiatan->status = 'pending';
        $kegiatan->save();

        return redirect()->route('panitia.kegiatan.index')->with('success', 'Kegiatan berhasil diperbarui dan diajukan ulang ke admin.');
    }

    public function destroy(Kegiatan $kegiatan)
    {
        if ($kegiatan->panitia_id !== Auth::id()) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        if ($kegiatan->image_path) {
            Storage::disk('public')->delete($kegiatan->image_path);
        }

        $kegiatan->delete();

        return redirect()->route('panitia.kegiatan.index')->with('success', 'Kegiatan berhasil dihapus.');
    }
}
