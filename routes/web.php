<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VerifyTicketController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController as AdminUser;
use App\Http\Controllers\Admin\KegiatanApprovalController as AdminApproval;
use App\Http\Controllers\Admin\LaporanController as AdminLaporan;
use App\Http\Controllers\Panitia\DashboardController as PanitiaDashboard;
use App\Http\Controllers\Panitia\KegiatanController as PanitiaKegiatan;
use App\Http\Controllers\Panitia\PesertaController as PanitiaPeserta;
use App\Http\Controllers\Panitia\PresensiController as PanitiaPresensi;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboard;
use App\Http\Controllers\Mahasiswa\EventController as MahasiswaEvent;
use App\Http\Controllers\Mahasiswa\TicketController as MahasiswaTicket;
use App\Http\Controllers\Mahasiswa\CertificateController as MahasiswaCertificate;
use App\Models\Kegiatan;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public landing page
Route::get('/', function () {
    $events = Kegiatan::where('status', 'approved')
        ->with('panitia')
        ->orderBy('tanggal', 'asc')
        ->limit(6)
        ->get();
    return view('welcome', compact('events'));
})->name('welcome');

// Public event details
Route::get('/events/{kegiatan}', [MahasiswaEvent::class, 'show'])->name('events.show');

// Public QR Code ticket and certificate verification
Route::get('/verify/ticket/{ticket_code}', [VerifyTicketController::class, 'verify'])->name('verify.ticket');

// Authentication routes (Laravel UI)
Auth::routes();

// Home redirection based on user role
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {

    // ADMIN Scope
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
        
        // CRUD User
        Route::resource('/users', AdminUser::class);
        
        // CRUD/Approval Kegiatan
        Route::get('/kegiatan', [AdminApproval::class, 'index'])->name('kegiatan.index');
        Route::post('/kegiatan/{kegiatan}/approve', [AdminApproval::class, 'approve'])->name('kegiatan.approve');
        Route::post('/kegiatan/{kegiatan}/reject', [AdminApproval::class, 'reject'])->name('kegiatan.reject');
        Route::delete('/kegiatan/{kegiatan}', [AdminApproval::class, 'destroy'])->name('kegiatan.destroy');
        
        // Reports
        Route::get('/laporan', [AdminLaporan::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pdf', [AdminLaporan::class, 'exportPdf'])->name('laporan.pdf');
    });

    // PANITIA Scope
    Route::middleware(['role:panitia'])->prefix('panitia')->name('panitia.')->group(function () {
        Route::get('/dashboard', [PanitiaDashboard::class, 'index'])->name('dashboard');
        
        // CRUD Kegiatan
        Route::resource('/kegiatan', PanitiaKegiatan::class);
        
        // Manage Participants
        Route::get('/peserta/{kegiatan}', [PanitiaPeserta::class, 'index'])->name('peserta.index');
        Route::post('/peserta/{pendaftaran}/check-in', [PanitiaPeserta::class, 'checkInManual'])->name('peserta.checkin');
        
        // QR Attendance Scanning
        Route::get('/presensi', [PanitiaPresensi::class, 'index'])->name('presensi.index');
        Route::post('/presensi/scan', [PanitiaPresensi::class, 'scan'])->name('presensi.scan');
    });

    // MAHASISWA Scope
    Route::middleware(['role:mahasiswa'])->group(function () {
        Route::get('/dashboard', [MahasiswaDashboard::class, 'index'])->name('mahasiswa.dashboard');
        Route::get('/mahasiswa/events', [MahasiswaEvent::class, 'index'])->name('mahasiswa.events.index');
        Route::post('/mahasiswa/events/{kegiatan}/register', [MahasiswaEvent::class, 'register'])->name('mahasiswa.events.register');
        
        // Ticket details and QR display
        Route::get('/mahasiswa/ticket/{pendaftaran}', [MahasiswaTicket::class, 'show'])->name('mahasiswa.ticket.show');
        
        // PDF Certificate Download
        Route::get('/mahasiswa/ticket/{pendaftaran}/certificate', [MahasiswaCertificate::class, 'download'])->name('mahasiswa.certificate.download');
    });

});
