<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\StudentVerification;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = User::whereIn('role', ['buyer', 'seller'])->count();

        $pendingVerifications = StudentVerification::where('status', 'pending')
            ->count();

        $approvedVerifications = StudentVerification::where('status', 'approved')
            ->count();

        return view('admin.dashboard', compact(
            'totalStudents',
            'pendingVerifications',
            'approvedVerifications'
        ));
    }
}