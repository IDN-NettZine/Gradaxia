<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use App\Models\Report;
use App\Models\StoreReview;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    private const REASONS = [
        'spam',
        'harassment',
        'fraud',
        'irrelevant',
        'inappropriate',
        'other',
    ];

    public function storeProductReview(
        Request $request,
        ProductReview $review
    ) {
        $review->load('orderItem.order');

        $reviewOwnerId = $review->orderItem?->order?->buyer_id;

        if (!$reviewOwnerId) {
            abort(404, 'Ulasan tidak ditemukan.');
        }

        return $this->createReport(
            $request,
            $review,
            (int) $reviewOwnerId
        );
    }

    public function storeStoreReview(
        Request $request,
        StoreReview $review
    ) {
        $review->load('order');

        $reviewOwnerId = $review->order?->buyer_id;

        if (!$reviewOwnerId) {
            abort(404, 'Ulasan tidak ditemukan.');
        }

        return $this->createReport(
            $request,
            $review,
            (int) $reviewOwnerId
        );
    }

    private function createReport(
        Request $request,
        ProductReview|StoreReview $review,
        int $reviewOwnerId
    ) {
        $validated = $request->validate([
            'reason' => [
                'required',
                Rule::in(self::REASONS),
            ],
            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $user = $request->user();

        if ((int) $user->id === $reviewOwnerId) {
            return back()->with(
                'error',
                'Kamu tidak dapat melaporkan ulasan sendiri.'
            );
        }

        try {
            $reportCreated = DB::transaction(function () use ($validated, $user, $review) {
                $lockedReview = $review->newQuery()
                    ->whereKey($review->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                $existingReport = Report::where('reporter_id', $user->id)
                    ->where(
                        'reportable_type',
                        $lockedReview->getMorphClass()
                    )
                    ->where('reportable_id', $lockedReview->getKey())
                    ->exists();

                if ($existingReport) {
                    return false;
                }

                $report = new Report([
                    'reporter_id' => $user->id,
                    'reason' => $validated['reason'],
                    'description' => $validated['description'] ?? null,
                    'status' => 'pending',
                ]);

                $report->reportable()->associate($lockedReview);
                $report->save();

                return true;
            }, 3);
        } catch (QueryException $exception) {
            $sqlState = $exception->errorInfo[0] ?? null;
            $driverCode = $exception->errorInfo[1] ?? null;

            $isDuplicate = $sqlState === '23505'
                || ($sqlState === '23000' && (int) $driverCode === 1062);

            if (!$isDuplicate) {
                throw $exception;
            }

            return back()->with(
                'error',
                'Kamu sudah melaporkan ulasan ini.'
            );
        }

        if (!$reportCreated) {
            return back()->with(
                'error',
                'Kamu sudah melaporkan ulasan ini.'
            );
        }

        return back()->with(
            'success',
            'Laporan berhasil dikirim dan menunggu pemeriksaan admin.'
        );
    }

    public function index(Request $request)
    {
        $reports = Report::where('reporter_id', $request->user()->id)
            ->with(['reportable'])
            ->latest()
            ->paginate(10);

        return view(
            'account.reports.index',
            compact('reports')
        );
    }
}
