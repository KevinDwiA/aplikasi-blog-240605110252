<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('dashboard.index', [
            'nama_lengkap' => trim($user->nama_depan . ' ' . $user->nama_belakang),
            'waktu_login' => session('waktu_login'),
        ]);
    }
}
