<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'status' => [
                'nullable',
                Rule::in([
                    'pending',
                    'reviewed',
                    'resolved',
                    'rejected',
                ]),
            ],
        ]);

        $query = Report::with([
            'reporter',
            'admin',
            'reportable',
        ])->latest();

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        $reports = $query
            ->paginate(15)
            ->withQueryString();

        return view(
            'admin.reports.index',
            compact('reports')
        );
    }

    public function show(Report $report)
    {
        $report->load([
            'reporter',
            'admin',
            'reportable.moderator',
        ]);

        return view(
            'admin.reports.show',
            compact('report')
        );
    }

    public function updateStatus(
        Request $request,
        Report $report
    ) {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'reviewed',
                    'resolved',
                    'rejected',
                ]),
            ],
            'admin_notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $result = DB::transaction(function () use ($request, $report, $validated) {
            $lockedReport = Report::whereKey($report->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Laporan yang sudah selesai tidak boleh diproses ulang.
            if (in_array($lockedReport->status, ['resolved', 'rejected'])) {
                return 'finished';
            }

            // Laporan harus diperiksa sebelum diselesaikan.
            if (
                in_array($validated['status'], ['resolved', 'rejected'])
                && $lockedReport->status !== 'reviewed'
            ) {
                return 'must_review_first';
            }

            // Pending hanya boleh berubah menjadi reviewed.
            if (
                $lockedReport->status === 'pending'
                && $validated['status'] !== 'reviewed'
            ) {
                return 'invalid_transition';
            }

            $lockedReport->update([
                'status' => $validated['status'],
                'admin_id' => $request->user()->id,

                // Pertahankan catatan lama jika field tidak dikirim.
                'admin_notes' => $request->exists('admin_notes')
                    ? ($validated['admin_notes'] ?? null)
                    : $lockedReport->admin_notes,

                // Simpan waktu pertama kali laporan ditinjau.
                'reviewed_at' => $lockedReport->reviewed_at ?? now(),
            ]);

            return 'success';
        }, 3);

        if ($result === 'finished') {
            return back()->with(
                'error',
                'Laporan ini sudah selesai diproses.'
            );
        }

        if ($result === 'must_review_first') {
            return back()->with(
                'error',
                'Tandai laporan sebagai reviewed terlebih dahulu.'
            );
        }

        if ($result === 'invalid_transition') {
            return back()->with(
                'error',
                'Perubahan status laporan tidak valid.'
            );
        }

        return redirect()
            ->route('admin.reports.show', $report)
            ->with(
                'success',
                'Status laporan berhasil diperbarui.'
            );
    }
}
