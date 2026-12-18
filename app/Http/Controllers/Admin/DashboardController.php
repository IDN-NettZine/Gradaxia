<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\StudentVerification;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik pengguna.
        $totalStudents = User::whereIn('role', ['buyer', 'seller'])
            ->count();

        // Statistik verifikasi.
        $pendingVerifications = StudentVerification::where('status', 'pending')
            ->count();

        $approvedVerifications = StudentVerification::where('status', 'approved')
            ->count();

        $rejectedVerifications = StudentVerification::where('status', 'rejected')
            ->count();

        // Pengajuan verifikasi terbaru.
        $recentVerifications = StudentVerification::with([
            'user.studentProfile.studyProgram',
        ])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'totalStudents',
            'pendingVerifications',
            'approvedVerifications',
            'rejectedVerifications',
            'recentVerifications'
        ));
    }
}
