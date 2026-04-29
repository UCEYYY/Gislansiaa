<?php

namespace App\Http\Controllers;

use App\Models\Lansia;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Lansia::count(),
            'confirmed' => Lansia::where('status', 'dikonfirmasi')->count(),
            'pending' => Lansia::where('status', 'menunggu')->count(),
            'rejected' => Lansia::where('status', 'ditolak')->count(),
            'deceased' => Lansia::where('status', 'meninggal')->count(),
        ];

        // Get recent lansias
        $recentLansias = Lansia::with('user')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get(['uuid', 'nama', 'nik', 'status', 'user_id', 'created_at']);

        // Get pending lansias (untuk admin verification)
        $pendingLansias = Lansia::with('user')
            ->where('status', 'menunggu')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get(['uuid', 'nama', 'nik', 'status', 'user_id', 'created_at']);

        // Map markers untuk peta
        $lansias = Lansia::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get(['uuid', 'nama', 'latitude', 'longitude', 'status']);

        $totalUsers = User::count();

        return view('dashboard', compact('stats', 'recentLansias', 'pendingLansias', 'lansias', 'totalUsers'));
    }
}
