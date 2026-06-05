<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Redirect logged-in users to their respective dashboards.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->hasRole('panitia')) {
            return redirect()->route('panitia.dashboard');
        } elseif ($user->hasRole('mahasiswa')) {
            return redirect()->route('mahasiswa.dashboard');
        }

        Auth::logout();
        return redirect()->route('login')->with('error', 'Role tidak dikenali. Silakan hubungi admin.');
    }
}
