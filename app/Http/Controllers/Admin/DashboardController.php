<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'Total Event' => Event::count(),
            'Mahasiswa' => User::where('role', 'mahasiswa')->count(),
            'Total Pendaftaran' => Registration::count(),
            'Menunggu Konfirmasi' => Registration::where('status', 'menunggu')->count(),
        ];

        $terbaru = Registration::with('user', 'event')->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'terbaru'));
    }
}
