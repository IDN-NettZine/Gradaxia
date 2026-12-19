<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = $request->user()
            ->notifications()
            ->latest()
            ->paginate(10);

        return view(
            'account.notifications.index',
            compact('notifications')
        );
    }

    /**
     * Mengambil jumlah unread dan 5 notifikasi terbaru.
     * Digunakan oleh navbar melalui polling.
     */
    public function poll(Request $request)
    {
        $user = $request->user();

        $notifications = $user->notifications()
            ->latest()
            ->limit(5)
            ->get()
            ->map(function ($notification) use ($request) {
                $data = $notification->data;

                $url = $data['url'] ?? null;

                return [
                    'id' => $notification->id,
                    'title' => $data['title'] ?? 'Notifikasi Gradexia',
                    'message' => $data['message'] ?? 'Ada informasi baru.',
                    'type' => $data['type'] ?? 'general',
                    'status' => $data['status'] ?? 'info',
                    'created_at' => $notification->created_at
                        ->translatedFormat('d M Y, H:i'),
                    'is_unread' => $notification->read_at === null,
                    'read_url' => route(
                        'account.notifications.read',
                        $notification->id
                    ),
                    'safe_url' => $this->isSafeRedirect($url, $request)
                        ? $url
                        : route('account.notifications.index'),
                ];
            });

        return response()->json([
            'unread_count' => $user->unreadNotifications()->count(),
            'notifications' => $notifications,
        ]);
    }

    public function markAsRead(Request $request, string $id)
    {
        $notification = $request->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        $url = $notification->data['url'] ?? null;

        if (!$this->isSafeRedirect($url, $request)) {
            return redirect()->route('account.notifications.index');
        }

        return redirect()->to($url);
    }

    public function markAllAsRead(Request $request)
    {
        $request->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return back()->with(
            'success',
            'Semua notifikasi berhasil ditandai sudah dibaca.'
        );
    }

    /**
     * Memastikan URL redirect hanya menuju aplikasi sendiri.
     */
    private function isSafeRedirect(?string $url, Request $request): bool
    {
        if (!$url || !is_string($url)) {
            return false;
        }

        if (Str::contains($url, ['\\', "\r", "\n"])) {
            return false;
        }

        $parts = parse_url($url);

        if ($parts === false) {
            return false;
        }

        if (!isset($parts['host'])) {
            return isset($parts['path'])
                && str_starts_with($parts['path'], '/')
                && !str_starts_with($parts['path'], '//');
        }

        return in_array(
            $parts['scheme'] ?? '',
            ['http', 'https'],
            true
        ) && strcasecmp($parts['host'], $request->getHost()) === 0;
    }
}
