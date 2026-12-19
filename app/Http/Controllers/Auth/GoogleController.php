<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $google = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Login dengan Google gagal, silakan coba lagi.']);
        }

        // Cari berdasarkan google_id, kalau belum ada cocokkan lewat email
        $user = User::where('google_id', $google->getId())
            ->orWhere('email', $google->getEmail())
            ->first();

        if ($user) {
            // Akun lama (daftar manual) -> hubungkan ke Google
            if (! $user->google_id) {
                $user->forceFill(['google_id' => $google->getId()])->save();
            }
        } else {
            // Akun baru
            $user = new User();
            $user->forceFill([
                'name'              => $google->getName() ?? Str::before($google->getEmail(), '@'),
                'email'             => $google->getEmail(),
                'google_id'         => $google->getId(),
                'password'          => Hash::make(Str::random(32)),
                'email_verified_at' => now(),
            ])->save();
        }

        Auth::login($user, true);
        request()->session()->regenerate();

        if ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('marketplace.index'));
    }
}
