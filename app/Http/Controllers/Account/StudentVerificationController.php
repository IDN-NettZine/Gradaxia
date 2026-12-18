<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Mail\CampusEmailOtpMail;
use App\Models\Campus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentVerificationController extends Controller
{
    /**
     * Menampilkan halaman verifikasi mahasiswa.
     */
    public function index(Request $request)
    {
        $verification = $request->user()->studentVerification;

        return view('account.verification.index', compact('verification'));
    }

    /**
     * Mengirim pengajuan verifikasi dan OTP.
     */

    public function store(Request $request)
    {
        $user = $request->user();

        $campus = Campus::where('slug', 'politeknik-caltex-riau')->firstOrFail();

        if (empty($campus->email_domain)) {
            return back()->withErrors([
                'campus_email' => 'Domain email kampus belum dikonfigurasi.',
            ]);
        }

        $verification = $user->studentVerification;

        $emailDomain = preg_quote($campus->email_domain, '/');

        $validated = $request->validate(
            [
                'campus_email' => ['required', 'email', 'max:255', 'regex:/^[^@\s]+@' . $emailDomain . '$/i', Rule::unique('student_verifications', 'campus_email')->ignore($verification?->id)],

                'ktm' => [$verification?->status === 'rejected' || !$verification?->ktm_path ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            ],
            [
                'campus_email.regex' => 'Gunakan email mahasiswa dengan domain @' . $campus->email_domain . '.',
                'campus_email.unique' => 'Email kampus ini sudah digunakan akun lain.',
                'ktm.required' => 'Silakan unggah KTM terlebih dahulu.',
                'ktm.mimes' => 'Format KTM harus JPG, PNG, atau PDF.',
                'ktm.max' => 'Ukuran file KTM maksimal 5 MB.',
            ],
        );

        $newEmail = strtolower($validated['campus_email']);
        $oldEmail = $verification?->campus_email;

        $emailChanged = $oldEmail !== $newEmail;
        $mustResubmit = $verification?->status === 'rejected';

        $data = [
            'campus_email' => $newEmail,
        ];

        // Email berubah: verifikasi email harus diulang.
        if ($emailChanged) {
            $data['campus_email_verified_at'] = null;
        }

        $oldKtmPath = null;
        $newPath = null;

        // Simpan KTM baru jika diunggah.
        if ($request->hasFile('ktm')) {
            $newPath = $request->file('ktm')->store('student-verifications/ktm', 'local');

            $data['ktm_path'] = $newPath;
            $oldKtmPath = $verification?->ktm_path;
        }

        // Pengajuan baru atau pengajuan ulang.
        if ($emailChanged || $request->hasFile('ktm') || $mustResubmit) {
            $data['status'] = 'pending';
            $data['admin_id'] = null;
            $data['reviewed_at'] = null;
            $data['rejection_reason'] = null;
        }

        // Simpan perubahan ke database.
        $verification = $user->studentVerification()->updateOrCreate(['user_id' => $user->id], $data);

        // Hapus KTM lama setelah data baru berhasil tersimpan.
        if ($oldKtmPath && $newPath) {
            Storage::disk('local')->delete($oldKtmPath);
        }

        // Jika email masih terverifikasi, tidak perlu OTP.
        if ($verification->campus_email_verified_at) {
            return redirect()->route('account.verification')->with('success', 'Pengajuan ulang berhasil dikirim dan menunggu pemeriksaan admin.');
        }

        // Kirim OTP jika email belum diverifikasi.
        if (!$this->sendOtp($verification)) {
            return redirect()
                ->route('account.verification')
                ->withErrors([
                    'otp' => 'OTP belum dapat dikirim. Tunggu beberapa saat atau coba lagi nanti.',
                ]);
        }

        return redirect()->route('account.verification')->with('success', 'Kode OTP berhasil dikirim ke email kampus kamu.');
    }

    /**
     * Memverifikasi kode OTP.
     */
    public function verifyOtp(Request $request)
    {
        $request->validate(
            [
                'otp' => ['required', 'digits:6'],
            ],
            [
                'otp.required' => 'Masukkan kode OTP.',
                'otp.digits' => 'Kode OTP harus terdiri dari 6 angka.',
            ],
        );

        $verification = $request->user()->studentVerification;

        if (!$verification || !$verification->campus_email_otp_hash) {
            return back()->withErrors([
                'otp' => 'Silakan minta kode OTP terlebih dahulu.',
            ]);
        }

        if ($verification->campus_email_verified_at) {
            return back()->with('success', 'Email kampus sudah terverifikasi.');
        }

        // Maksimal 5 kali percobaan.
        if ($verification->campus_email_otp_attempts >= 5) {
            return back()->withErrors([
                'otp' => 'Batas percobaan OTP tercapai. Silakan minta kode baru.',
            ]);
        }

        // Periksa masa berlaku OTP.
        if (!$verification->campus_email_otp_expires_at || $verification->campus_email_otp_expires_at->isPast()) {
            return back()->withErrors([
                'otp' => 'Kode OTP sudah kedaluwarsa. Silakan minta kode baru.',
            ]);
        }

        // Hitung percobaan.
        $verification->increment('campus_email_otp_attempts');

        $verification->refresh();

        // Periksa kecocokan OTP.
        if (!Hash::check($request->otp, $verification->campus_email_otp_hash)) {
            return back()->withErrors([
                'otp' => 'Kode OTP yang kamu masukkan salah.',
            ]);
        }

        // Email berhasil diverifikasi.
        $verification->update([
            'campus_email_verified_at' => now(),
            'campus_email_otp_hash' => null,
            'campus_email_otp_expires_at' => null,
            'campus_email_otp_sent_at' => null,
            'campus_email_otp_attempts' => 0,
        ]);

        return redirect()->route('account.verification')->with('success', 'Email kampus berhasil diverifikasi!');
    }

    /**
     * Mengirim ulang kode OTP.
     */
    public function resendOtp(Request $request)
    {
        $verification = $request->user()->studentVerification;

        if (!$verification || !$verification->campus_email) {
            return back()->withErrors([
                'otp' => 'Silakan ajukan verifikasi email terlebih dahulu.',
            ]);
        }

        if ($verification->campus_email_verified_at) {
            return back()->with('success', 'Email kampus sudah terverifikasi.');
        }

        if (!$this->sendOtp($verification)) {
            $key = 'resend-otp:' . $request->user()->id;
            $seconds = RateLimiter::availableIn($key);

            return back()->withErrors([
                'otp' => "Tunggu {$seconds} detik sebelum meminta OTP baru.",
            ]);
        }

        return back()->with('success', 'Kode OTP berhasil dikirim.');
    }

    /**
     * Generate, simpan, dan kirim OTP.
     */
    private function sendOtp($verification): bool
    {
        $key = 'resend-otp:' . $verification->user_id;

        // Maksimal satu pengiriman setiap 60 detik.
        if (RateLimiter::tooManyAttempts($key, 1)) {
            return false;
        }

        // Generate OTP enam digit.
        $otp = (string) random_int(100000, 999999);

        // Simpan hash OTP.
        $verification->update([
            'campus_email_otp_hash' => Hash::make($otp),
            'campus_email_otp_expires_at' => now()->addMinutes(5),
            'campus_email_otp_sent_at' => now(),
            'campus_email_otp_attempts' => 0,
        ]);

        // Terapkan cooldown sebelum pengiriman.
        RateLimiter::hit($key, 60);

        try {
            Mail::to($verification->campus_email)->send(new CampusEmailOtpMail($otp));

            return true;
        } catch (\Throwable $e) {
            // Jika email gagal dikirim, batalkan cooldown.
            RateLimiter::clear($key);

            $verification->update([
                'campus_email_otp_hash' => null,
                'campus_email_otp_expires_at' => null,
                'campus_email_otp_sent_at' => null,
                'campus_email_otp_attempts' => 0,
            ]);

            report($e);

            return false;
        }
    }
}
