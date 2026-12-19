<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentVerification;
use App\Notifications\StudentVerificationStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class VerificationController extends Controller
{
    /**
     * Menampilkan daftar pengajuan verifikasi mahasiswa.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $allowedStatuses = ['pending', 'approved', 'rejected'];

        if (!in_array($status, $allowedStatuses, true)) {
            $status = null;
        }

        $verifications = StudentVerification::with([
            'user.studentProfile.studyProgram',
        ])
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query
                        ->where('campus_email', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('user.studentProfile', function ($profileQuery) use ($search) {
                            $profileQuery->where(
                                'student_number',
                                'like',
                                "%{$search}%"
                            );
                        });
                });
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => StudentVerification::count(),
            'approved' => StudentVerification::where('status', 'approved')->count(),
            'pending' => StudentVerification::where('status', 'pending')->count(),
            'rejected' => StudentVerification::where('status', 'rejected')->count(),
        ];

        return view(
            'admin.verifications.index',
            compact('verifications', 'search', 'status', 'stats')
        );
    }

    /**
     * Menampilkan detail pengajuan verifikasi mahasiswa.
     */
    public function show(StudentVerification $verification)
    {
        $verification->load([
            'user.studentProfile.studyProgram',
            'admin',
        ]);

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

        return $disk->response(
            $verification->ktm_path,
            'dokumen-ktm',
            [
                'Content-Disposition' => 'inline',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    /**
     * Menyetujui pengajuan verifikasi KTM.
     */
    public function approve(StudentVerification $verification)
    {
        $result = DB::transaction(function () use ($verification) {
            $lockedVerification = StudentVerification::query()
                ->with('user')
                ->lockForUpdate()
                ->findOrFail($verification->id);

            if ($lockedVerification->status !== 'pending') {
                return [
                    'error' => 'Pengajuan ini sudah diproses sebelumnya.',
                ];
            }

            if (!$lockedVerification->campus_email_verified_at) {
                return [
                    'error' => 'Email kampus belum diverifikasi.',
                ];
            }

            if (
                !$lockedVerification->ktm_path ||
                !Storage::disk('local')->exists($lockedVerification->ktm_path)
            ) {
                return [
                    'error' => 'Dokumen KTM tidak ditemukan.',
                ];
            }

            $lockedVerification->update([
                'status' => 'approved',
                'admin_id' => auth()->id(),
                'reviewed_at' => now(),
                'rejection_reason' => null,
            ]);

            return [
                'verification' => $lockedVerification,
                'user' => $lockedVerification->user,
            ];
        }, 3);

        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }

        /*
         * Notifikasi dikirim setelah transaksi berhasil.
         * Kegagalan notifikasi tidak membatalkan keputusan admin.
         */
        $notificationFailed = false;

        try {
            $result['user']->notify(
                new StudentVerificationStatusNotification('approved')
            );
        } catch (Throwable $e) {
            report($e);
            $notificationFailed = true;
        }

        $redirect = redirect()
            ->route(
                'admin.verifications.show',
                $result['verification']->id
            )
            ->with(
                'success',
                'Pengajuan verifikasi berhasil disetujui.'
            );

        if ($notificationFailed) {
            $redirect->with(
                'warning',
                'Keputusan berhasil disimpan, tetapi notifikasi mahasiswa gagal dikirim.'
            );
        }

        return $redirect;
    }

    /**
     * Menolak pengajuan verifikasi KTM.
     */
    public function reject(
        Request $request,
        StudentVerification $verification
    ) {
        $validated = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'min:10',
                'max:1000',
            ],
        ]);

        $result = DB::transaction(function () use ($verification, $validated) {
            $lockedVerification = StudentVerification::query()
                ->with('user')
                ->lockForUpdate()
                ->findOrFail($verification->id);

            if ($lockedVerification->status !== 'pending') {
                return [
                    'error' => 'Pengajuan ini sudah diproses sebelumnya.',
                ];
            }

            $lockedVerification->update([
                'status' => 'rejected',
                'admin_id' => auth()->id(),
                'reviewed_at' => now(),
                'rejection_reason' => $validated['rejection_reason'],
            ]);

            return [
                'verification' => $lockedVerification,
                'user' => $lockedVerification->user,
            ];
        }, 3);

        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }

        /*
         * Notifikasi dikirim setelah transaksi berhasil.
         */
        $notificationFailed = false;

        try {
            $result['user']->notify(
                new StudentVerificationStatusNotification(
                    'rejected',
                    $validated['rejection_reason']
                )
            );
        } catch (Throwable $e) {
            report($e);
            $notificationFailed = true;
        }

        $redirect = redirect()
            ->route(
                'admin.verifications.show',
                $result['verification']->id
            )
            ->with(
                'success',
                'Pengajuan verifikasi berhasil ditolak.'
            );

        if ($notificationFailed) {
            $redirect->with(
                'warning',
                'Keputusan berhasil disimpan, tetapi notifikasi mahasiswa gagal dikirim.'
            );
        }

        return $redirect;
    }
}
