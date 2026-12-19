<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Store;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreController extends Controller
{
    public function create()
    {
        $user = auth()->user();
        $verification = $user->studentVerification;

        if (
            !$verification ||
            $verification->status !== 'approved' ||
            !$verification->campus_email_verified_at
        ) {
            return redirect()
                ->route('account.verification')
                ->with('error', 'Kamu harus menyelesaikan verifikasi mahasiswa sebelum membuka toko.');
        }

        if ($user->store) {
            return redirect()->route('account.store.show');
        }

        return view('account.store.create');
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $verification = $user->studentVerification;

        if (
            !$verification ||
            $verification->status !== 'approved' ||
            !$verification->campus_email_verified_at
        ) {
            return redirect()
                ->route('account.verification')
                ->with('error', 'Akun kamu belum memenuhi persyaratan untuk membuka toko.');
        }

        if ($user->store) {
            return redirect()->route('account.store.show');
        }

        $validated = $request->validate([
            'store_name' => [
                'required',
                'string',
                'min:3',
                'max:255',
                'unique:stores,store_name',
            ],
            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        try {
            Store::create([
                'user_id' => $user->id,
                'store_name' => $validated['store_name'],
                'slug' => Str::slug($validated['store_name']) . '-' . $user->id,
                'description' => $validated['description'] ?? null,
                'status' => 'active',
            ]);
        } catch (QueryException $exception) {
            $existingStore = Store::where('user_id', $user->id)->first();

            if ($existingStore) {
                return redirect()->route('account.store.show');
            }

            throw $exception;
        }

        return redirect()
            ->route('account.store.show')
            ->with('success', 'Toko berhasil dibuat!');
    }

    public function show()
    {
        $store = auth()->user()->store;

        if (!$store) {
            return redirect()->route('account.store.create');
        }

        $products = $store->products()
            ->with(['images', 'category'])
            ->latest()
            ->take(8)
            ->get();

        $stats = [
            'total_products' => $store->products()->count(),
            'published_products' => $store->products()->where('status', 'published')->count(),
            'pending_products' => $store->products()->where('status', 'pending')->count(),
            'low_stock_products' => $store->products()
                ->where('type', 'goods')
                ->where('status', 'published')
                ->where('stock', '<=', 3)
                ->count(),
            'incoming_orders' => Order::where('store_id', $store->id)
                ->whereIn('status', ['pending', 'confirmed', 'ready_for_meetup'])
                ->count(),
            'completed_orders' => Order::where('store_id', $store->id)
                ->where('status', 'completed')
                ->count(),
            'revenue' => Order::where('store_id', $store->id)
                ->where('status', 'completed')
                ->sum('total_amount'),
        ];

        $recentOrders = Order::with('buyer')
            ->where('store_id', $store->id)
            ->latest()
            ->take(5)
            ->get();

        return view('account.store.show', compact('store', 'products', 'stats', 'recentOrders'));
    }

    public function edit()
    {
        $store = auth()->user()->store;

        if (!$store) {
            return redirect()->route('account.store.create');
        }

        return view('account.store.edit', compact('store'));
    }

    public function update(Request $request)
    {
        $store = $request->user()->store;

        if (!$store) {
            return redirect()->route('account.store.create');
        }

        $validated = $request->validate([
            'store_name' => [
                'required',
                'string',
                'min:3',
                'max:255',
                Rule::unique('stores', 'store_name')->ignore($store->id),
            ],
            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $store->update([
            'store_name' => $validated['store_name'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('account.store.show')
            ->with('success', 'Profil toko berhasil diperbarui.');
    }
}
