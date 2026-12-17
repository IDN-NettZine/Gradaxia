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

        return view('account.verification.index', compact(
            'verification'
        ));
    }

    /**
     * Mengirim pengajuan verifikasi dan OTP.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $campus = Campus::where(
            'slug',
            'politeknik-caltex-riau'
        )->firstOrFail();

        if (empty($campus->email_domain)) {
            return back()->withErrors([
                'campus_email' => 'Domain email kampus belum dikonfigurasi.',
            ]);
        }

        $verification = $user->studentVerification;

        $emailDomain = preg_quote($campus->email_domain, '/');

        $validated = $request->validate([
            'campus_email' => [
                'required',
                'email',
                'max:255',
                'regex:/^[^@\s]+@' . $emailDomain . '$/i',
                Rule::unique('student_verifications', 'campus_email')
                    ->ignore($verification?->id),
            ],

            'ktm' => [
                $verification?->ktm_path ? 'nullable' : 'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],
        ], [
            'campus_email.regex' => 'Gunakan email mahasiswa dengan domain @' . $campus->email_domain . '.',
            'campus_email.unique' => 'Email kampus ini sudah digunakan akun lain.',
            'ktm.required' => 'Silakan unggah KTM terlebih dahulu.',
            'ktm.mimes' => 'Format KTM harus JPG, PNG, atau PDF.',
            'ktm.max' => 'Ukuran file KTM maksimal 5 MB.',
        ]);

        $newEmail = strtolower($validated['campus_email']);
        $oldEmail = $verification?->campus_email;

        $emailChanged = $oldEmail !== $newEmail;

        $data = [
            'campus_email' => $newEmail,
        ];

        // Email berubah: konfirmasi harus diulang.
        if ($emailChanged) {
            $data['campus_email_verified_at'] = null;
            $data['status'] = 'pending';
            $data['admin_id'] = null;
            $data['reviewed_at'] = null;
            $data['rejection_reason'] = null;
        }

        // Upload KTM baru.
        $oldKtmPath = null;

        if ($request->hasFile('ktm')) {
            $newPath = $request->file('ktm')
                ->store('student-verifications/ktm', 'local');

            $data['ktm_path'] = $newPath;

            $oldKtmPath = $verification?->ktm_path;

            // Dokumen baru berarti perlu pemeriksaan ulang.
            $data['status'] = 'pending';
            $data['admin_id'] = null;
            $data['reviewed_at'] = null;
            $data['rejection_reason'] = null;
        }

        $verification = $user->studentVerification()->updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        // Hapus KTM lama setelah data baru tersimpan.
        if ($oldKtmPath && $request->hasFile('ktm')) {
            Storage::disk('local')->delete($oldKtmPath);
        }

        // Email yang sudah diverifikasi tidak perlu OTP lagi.
        if ($verification->campus_email_verified_at) {
            return redirect()
                ->route('account.verification')
                ->with('success', 'Data verifikasi berhasil diperbarui.');
        }

        // Buat dan kirim OTP.
        $this->sendOtp($verification);

        return redirect()
            ->route('account.verification')
            ->with('success', 'Kode OTP berhasil dikirim ke email kampus kamu.');
    }

    /**
     * Memverifikasi kode OTP.
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Masukkan kode OTP.',
            'otp.digits' => 'Kode OTP harus terdiri dari 6 angka.',
        ]);

        $verification = $request->user()->studentVerification;

        if (!$verification || !$verification->campus_email_otp_hash) {
            return back()->withErrors([
                'otp' => 'Silakan minta kode OTP terlebih dahulu.',
            ]);
        }

        if ($verification->campus_email_verified_at) {
            return back()->with(
                'success',
                'Email kampus sudah terverifikasi.'
            );
        }

        // Maksimal 5 kali percobaan.
        if ($verification->campus_email_otp_attempts >= 5) {
            return back()->withErrors([
                'otp' => 'Batas percobaan OTP tercapai. Silakan minta kode baru.',
            ]);
        }

        // Periksa masa berlaku OTP.
        if (
            !$verification->campus_email_otp_expires_at ||
            $verification->campus_email_otp_expires_at->isPast()
        ) {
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

        return redirect()
            ->route('account.verification')
            ->with('success', 'Email kampus berhasil diverifikasi!');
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
            return back()->with(
                'success',
                'Email kampus sudah terverifikasi.'
            );
        }

        $key = 'resend-otp:' . $request->user()->id;

        // Maksimal satu pengiriman setiap 60 detik.
        if (RateLimiter::tooManyAttempts($key, 1)) {
            $seconds = RateLimiter::availableIn($key);

            return back()->withErrors([
                'otp' => "Tunggu {$seconds} detik sebelum meminta OTP baru.",
            ]);
        }

        RateLimiter::hit($key, 60);

        $this->sendOtp($verification);

        return back()->with(
            'success',
            'Kode OTP baru berhasil dikirim.'
        );
    }

    /**
     * Generate, simpan, dan kirim OTP.
     */
    private function sendOtp($verification): void
    {
        $otp = (string) random_int(100000, 999999);

        $verification->update([
            'campus_email_otp_hash' => Hash::make($otp),
            'campus_email_otp_expires_at' => now()->addMinutes(5),
            'campus_email_otp_sent_at' => now(),
            'campus_email_otp_attempts' => 0,
        ]);

        Mail::to($verification->campus_email)
            ->send(new CampusEmailOtpMail($otp));
    }
}
