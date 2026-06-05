<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kegiatan',
        'deskripsi',
        'tanggal',
        'waktu',
        'tempat',
        'kuota',
        'status',
        'panitia_id',
        'image_path',
    ];

    /**
     * Get the panitia (committee) organizing this event.
     */
    public function panitia()
    {
        return $this->belongsTo(User::class, 'panitia_id');
    }

    /**
     * Get all registrations for this event.
     */
    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class, 'kegiatan_id');
    }

    /**
     * Get the list of registered students for this event.
     */
    public function mahasiswas()
    {
        return $this->belongsToMany(User::class, 'pendaftarans', 'kegiatan_id', 'mahasiswa_id');
    }
}
