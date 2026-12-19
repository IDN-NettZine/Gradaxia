<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use App\Models\StoreReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewModerationController extends Controller
{
    public function hideProductReview(
        Request $request,
        ProductReview $review
    ) {
        return $this->hideReview(
            $request,
            $review
        );
    }

    public function hideStoreReview(
        Request $request,
        StoreReview $review
    ) {
        return $this->hideReview(
            $request,
            $review
        );
    }

    private function hideReview(
        Request $request,
        ProductReview|StoreReview $review
    ) {
        $validated = $request->validate([
            'moderation_reason' => [
                'required',
                'string',
                'min:5',
                'max:2000',
            ],
        ]);

        $result = DB::transaction(function () use ($review, $request, $validated) {
            $lockedReview = $review->newQuery()
                ->whereKey($review->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedReview->is_hidden) {
                return false;
            }

            $lockedReview->update([
                'is_hidden' => true,
                'hidden_by' => $request->user()->id,
                'hidden_at' => now(),
                'moderation_reason' => $validated['moderation_reason'],
            ]);

            return true;
        });

        if (!$result) {
            return back()->with(
                'error',
                'Ulasan ini sudah disembunyikan.'
            );
        }

        return back()->with(
            'success',
            'Ulasan berhasil disembunyikan.'
        );
    }

    public function unhideProductReview(
        ProductReview $review
    ) {
        return $this->unhideReview($review);
    }

    public function unhideStoreReview(
        StoreReview $review
    ) {
        return $this->unhideReview($review);
    }

    private function unhideReview(
        ProductReview|StoreReview $review
    ) {
        $result = DB::transaction(function () use ($review) {
            $lockedReview = $review->newQuery()
                ->whereKey($review->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if (!$lockedReview->is_hidden) {
                return false;
            }

            $lockedReview->update([
                'is_hidden' => false,
                'hidden_by' => null,
                'hidden_at' => null,
                'moderation_reason' => null,
            ]);

            return true;
        });

        if (!$result) {
            return back()->with(
                'error',
                'Ulasan ini sudah ditampilkan.'
            );
        }

        return back()->with(
            'success',
            'Ulasan berhasil ditampilkan kembali.'
        );
    }
}
