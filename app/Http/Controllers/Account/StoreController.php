<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;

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
            // Menangani jika user sudah memiliki toko
            // akibat request yang masuk bersamaan.
            $existingStore = Store::where('user_id', $user->id)->first();

            if ($existingStore) {
                return redirect()
                    ->route('account.store.show');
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

        return view('account.store.show', compact('store'));
    }
}
    