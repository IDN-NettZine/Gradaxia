<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VerificationController extends Controller
{
    /**
     * Menampilkan daftar pengajuan verifikasi mahasiswa.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $status = $request->query('status');

        $allowedStatuses = ['not_submitted', 'pending', 'approved', 'rejected'];

        if (!in_array($status, $allowedStatuses, true)) {
            $status = null;
        }

        $verifications = StudentVerification::with(['user.studentProfile.studyProgram'])
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query
                        ->where('campus_email', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('user.studentProfile', function ($profileQuery) use ($search) {
                            $profileQuery->where('student_number', 'like', "%{$search}%");
                        });
                });
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.verifications.index', compact('verifications', 'search', 'status'));
    }

    /**
     * Menampilkan detail pengajuan verifikasi mahasiswa.
     */
    public function show(StudentVerification $verification)
    {
        $verification->load(['user.studentProfile.studyProgram', 'admin']);

        return view('admin.verifications.show', compact('verification'));
    }

    /**
     * Menampilkan dokumen KTM secara privat.
     */
    public function showKtm(StudentVerification $verification)
    {
        abort_unless($verification->ktm_path, 404);

        $disk = Storage::disk('local');

        abort_unless($disk->exists($verification->ktm_path), 404);

        return $disk->response($verification->ktm_path, 'dokumen-ktm', [
            'Content-Disposition' => 'inline',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Menyetujui pengajuan verifikasi KTM.
     */
    public function approve(StudentVerification $verification)
    {
        // Pastikan pengajuan masih menunggu pemeriksaan.
        abort_unless($verification->status === 'pending', 403);

        // Email kampus wajib sudah diverifikasi.
        if (!$verification->campus_email_verified_at) {
            return back()->with(
                'error',
                'Email kampus belum diverifikasi.'
            );
        }

        // Pastikan dokumen KTM tersedia.
        if (
            !$verification->ktm_path ||
            !Storage::disk('local')->exists($verification->ktm_path)
        ) {
            return back()->with(
                'error',
                'Dokumen KTM tidak ditemukan.'
            );
        }

        $verification->update([
            'status' => 'approved',
            'admin_id' => auth()->id(),
            'reviewed_at' => now(),
            'rejection_reason' => null,
        ]);

        return redirect()
            ->route('admin.verifications.show', $verification->id)
            ->with('success', 'Pengajuan verifikasi berhasil disetujui.');
    }


    /**
     * Menolak pengajuan verifikasi KTM.
     */
    public function reject(Request $request, StudentVerification $verification)
    {
        $validated = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'min:10',
                'max:1000',
            ],
        ]);

        abort_unless($verification->status === 'pending', 403);

        $verification->update([
            'status' => 'rejected',
            'admin_id' => auth()->id(),
            'reviewed_at' => now(),
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return redirect()
            ->route('admin.verifications.show', $verification->id)
            ->with('success', 'Pengajuan verifikasi berhasil ditolak.');
    }
}
