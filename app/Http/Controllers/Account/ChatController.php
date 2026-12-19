<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    // Daftar percakapan pengguna.
    public function index()
    {
        $userId = auth()->id();

        $conversations = Conversation::with([
            'buyer',
            'seller',
            'product',
            'latestMessage.sender',
        ])
            ->where(function ($query) use ($userId) {
                $query->where('buyer_id', $userId)
                    ->orWhere('seller_id', $userId);
            })
            ->withCount([
                'messages as unread_count' => function ($query) use ($userId) {
                    $query->whereNull('read_at')
                        ->where('sender_id', '!=', $userId);
                },
            ])
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at')
            ->paginate(15);

        return view('account.chat.index', compact('conversations'));
    }

    // Memulai percakapan dari halaman produk.
    public function start(Product $product)
    {
        $user = auth()->user();

        $product->load('store', 'images');

        if (
            $product->status !== 'published' ||
            !$product->store ||
            $product->store->status !== 'active'
        ) {
            abort(404, 'Produk tidak tersedia.');
        }

        if ((int) $product->store->user_id === (int) $user->id) {
            return back()->with(
                'error',
                'Kamu tidak dapat menghubungi tokomu sendiri.'
            );
        }

        $primaryImage = $product->images
            ->firstWhere('is_primary', true)
            ?? $product->images->first();

        $conversation = DB::transaction(function () use ($product, $user, $primaryImage) {
            return Conversation::firstOrCreate(
                [
                    'buyer_id' => $user->id,
                    'seller_id' => $product->store->user_id,
                    'product_id' => $product->id,
                ],
                [
                    'product_name' => $product->name,
                    'product_image' => $primaryImage?->image_path,
                    'last_message_at' => now(),
                ]
            );
        }, 3);

        return redirect()->route('account.chat.show', $conversation);
    }

    // Menampilkan detail percakapan.
    public function show(Conversation $conversation)
    {
        $this->authorizeConversation($conversation);

        $conversation->load([
            'buyer',
            'seller',
            'product',
        ]);

        // Ambil maksimal 100 pesan terakhir.
        $messages = $conversation->messages()
            ->with('sender')
            ->latest('id')
            ->limit(100)
            ->get()
            ->reverse()
            ->values();

        // Tandai hanya pesan yang benar-benar ditampilkan sebagai dibaca.
        $messageIds = $messages
            ->where('sender_id', '!=', auth()->id())
            ->pluck('id');

        if ($messageIds->isNotEmpty()) {
            $conversation->messages()
                ->whereIn('id', $messageIds)
                ->whereNull('read_at')
                ->update([
                    'read_at' => now(),
                ]);
        }

        return view('account.chat.show', compact(
            'conversation',
            'messages'
        ));
    }

    // Mengirim pesan.
    public function send(Request $request, Conversation $conversation)
    {
        $this->authorizeConversation($conversation);

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $messageText = trim($validated['message']);

        if ($messageText === '') {
            return response()->json([
                'success' => false,
                'message' => 'Pesan tidak boleh kosong.',
            ], 422);
        }

        $userId = $request->user()->id;

        $message = DB::transaction(function () use ($conversation, $messageText, $userId) {
            $lockedConversation = Conversation::whereKey($conversation->id)
                ->lockForUpdate()
                ->firstOrFail();

            $message = $lockedConversation->messages()->create([
                'sender_id' => $userId,
                'message' => $messageText,
            ]);

            $lockedConversation->update([
                'last_message_at' => now(),
            ]);

            return $message;
        }, 3);

        $message->load('sender');

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'message' => $message->message,
                'sender_id' => $message->sender_id,
                'sender_name' => $message->sender->name,
                'created_at' => $message->created_at->toIso8601String(),
            ],
        ], 201);
    }

    // Mengambil pesan baru untuk polling.
    public function fetch(Request $request, Conversation $conversation)
    {
        $this->authorizeConversation($conversation);

        $validated = $request->validate([
            'after' => ['nullable', 'integer', 'min:0'],
        ]);

        $afterId = $validated['after'] ?? 0;
        $userId = $request->user()->id;

        $messages = $conversation->messages()
            ->with('sender')
            ->where('id', '>', $afterId)
            ->orderBy('id')
            ->limit(100)
            ->get();

        // Tandai hanya pesan masuk yang benar-benar diambil.
        $incomingMessageIds = $messages
            ->where('sender_id', '!=', $userId)
            ->pluck('id');

        if ($incomingMessageIds->isNotEmpty()) {
            $conversation->messages()
                ->whereIn('id', $incomingMessageIds)
                ->whereNull('read_at')
                ->update([
                    'read_at' => now(),
                ]);
        }

        return response()->json([
            'messages' => $messages->map(function ($message) {
                return [
                    'id' => $message->id,
                    'message' => $message->message,
                    'sender_id' => $message->sender_id,
                    'sender_name' => $message->sender->name,
                    'created_at' => $message->created_at->toIso8601String(),
                ];
            }),
        ]);
    }

    // Memastikan pengguna merupakan peserta percakapan.
    private function authorizeConversation(Conversation $conversation): void
    {
        $userId = (int) auth()->id();

        abort_unless(
            $userId === (int) $conversation->buyer_id ||
            $userId === (int) $conversation->seller_id,
            403,
            'Kamu tidak memiliki akses ke percakapan ini.'
        );
    }
}
