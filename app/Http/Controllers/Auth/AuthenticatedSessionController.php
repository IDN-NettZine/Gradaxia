<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Masukkan email atau NIM kamu.',
        ]);

        $loginInput = trim($credentials['email']);
        $remember = $request->boolean('remember');

        if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
            $authenticated = Auth::attempt([
                'email' => strtolower($loginInput),
                'password' => $credentials['password'],
            ], $remember);
        } else {
            $userByNim = \App\Models\User::whereHas('studentProfile', function ($query) use ($loginInput) {
                $query->where('student_number', $loginInput);
            })->first();

            $authenticated = $userByNim && Auth::attempt([
                'email' => $userByNim->email,
                'password' => $credentials['password'],
            ], $remember);
        }

        if (!$authenticated) {
            throw ValidationException::withMessages([
                'email' => 'Email/NIM atau password yang kamu masukkan salah.',
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::user();

        // Arahkan admin ke dashboard admin.
        if ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        }

        // Arahkan mahasiswa kembali ke halaman tujuan sebelumnya, atau ke marketplace.
        return redirect()->intended(route('marketplace.index'));
    }

    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('marketplace.index');
    }
}
