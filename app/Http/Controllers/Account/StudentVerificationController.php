<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Mail\CampusEmailOtpMail;
use App\Models\Campus;
use App\Models\StudentVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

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

        $campus = Campus::where('slug', 'politeknik-caltex-riau')
            ->firstOrFail();

        if (empty($campus->email_domain)) {
            return back()->withErrors([
                'campus_email' => 'Domain email kampus belum dikonfigurasi.',
            ]);
        }

        $existingVerification = $user->studentVerification;

        $emailDomain = preg_quote($campus->email_domain, '/');

        $validated = $request->validate([
            'campus_email' => [
                'required',
                'email',
                'max:255',
                'regex:/^[^@\s]+@' . $emailDomain . '$/i',
                Rule::unique('student_verifications', 'campus_email')
                    ->ignore($existingVerification?->id),
            ],

            'ktm' => [
                $existingVerification?->status === 'rejected' ||
                !$existingVerification?->ktm_path
                ? 'required'
                : 'nullable',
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

        $newPath = null;
        $oldKtmPath = null;

        /*
         * Simpan file baru terlebih dahulu.
         * Jika transaksi database gagal, file ini akan dihapus.
         */
        if ($request->hasFile('ktm')) {
            $newPath = $request->file('ktm')
                ->store('student-verifications/ktm', 'local');

            if (!$newPath) {
                return back()->withErrors([
                    'ktm' => 'Dokumen KTM gagal disimpan. Silakan coba lagi.',
                ]);
            }
        }

        try {
            $result = DB::transaction(function () use ($user, $newEmail, $newPath, &$oldKtmPath) {
                $verification = StudentVerification::where(
                    'user_id',
                    $user->id
                )->lockForUpdate()->first();

                $oldEmail = strtolower(
                    (string) ($verification?->campus_email ?? '')
                );

                $emailChanged = $oldEmail !== $newEmail;

                $mustResubmit = $verification?->status === 'rejected';

                $ktmChanged = $newPath !== null;

                $data = [
                    'campus_email' => $newEmail,
                ];

                if ($emailChanged) {
                    $data['campus_email_verified_at'] = null;
                }

                if ($ktmChanged) {
                    $oldKtmPath = $verification?->ktm_path;
                    $data['ktm_path'] = $newPath;
                }

                /*
                 * Pengajuan baru atau pengajuan ulang.
                 */
                if (
                    !$verification ||
                    $emailChanged ||
                    $ktmChanged ||
                    $mustResubmit
                ) {
                    $data['status'] = 'pending';
                    $data['admin_id'] = null;
                    $data['reviewed_at'] = null;
                    $data['rejection_reason'] = null;
                }

                $verification = StudentVerification::updateOrCreate(
                    ['user_id' => $user->id],
                    $data
                );

                return [
                    'id' => $verification->id,
                    'email_verified' => (bool) $verification->campus_email_verified_at,
                    'status' => $verification->status,
                    'changed' => (
                        $emailChanged ||
                        $ktmChanged ||
                        $mustResubmit
                    ),
                ];
            });
        } catch (Throwable $e) {
            /*
             * Hapus file baru jika penyimpanan database gagal.
             */
            if ($newPath) {
                Storage::disk('local')->delete($newPath);
            }

            throw $e;
        }

        /*
         * Hapus KTM lama setelah transaksi berhasil.
         */
        if ($oldKtmPath && $newPath) {
            Storage::disk('local')->delete($oldKtmPath);
        }

        $verification = StudentVerification::findOrFail(
            $result['id']
        );

        /*
         * Jika email sudah terverifikasi, OTP tidak diperlukan.
         */
        if ($result['email_verified']) {
            if ($result['changed']) {
                return redirect()
                    ->route('account.verification')
                    ->with(
                        'success',
                        'Pengajuan berhasil diperbarui dan menunggu pemeriksaan admin.'
                    );
            }

            return redirect()
                ->route('account.verification')
                ->with(
                    'success',
                    $result['status'] === 'approved'
                    ? 'Verifikasi mahasiswa kamu sudah disetujui.'
                    : 'Email kampus sudah terverifikasi. Pengajuan menunggu pemeriksaan admin.'
                );
        }

        /*
         * Kirim OTP jika email belum diverifikasi.
         */
        if (!$this->sendOtp($verification)) {
            return redirect()
                ->route('account.verification')
                ->withErrors([
                    'otp' => 'OTP belum dapat dikirim. Tunggu beberapa saat atau coba lagi nanti.',
                ]);
        }

        return redirect()
            ->route('account.verification')
            ->with(
                'success',
                'Kode OTP berhasil dikirim ke email kampus kamu.'
            );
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

        $result = DB::transaction(function () use ($request) {
            $verification = StudentVerification::where(
                'user_id',
                $request->user()->id
            )->lockForUpdate()->first();

            if (
                !$verification ||
                !$verification->campus_email_otp_hash
            ) {
                return 'missing';
            }

            if ($verification->campus_email_verified_at) {
                return 'verified';
            }

            if ($verification->status !== 'pending') {
                return 'invalid_status';
            }

            if ($verification->campus_email_otp_attempts >= 5) {
                return 'attempts_exceeded';
            }

            if (
                !$verification->campus_email_otp_expires_at ||
                $verification->campus_email_otp_expires_at->isPast()
            ) {
                return 'expired';
            }

            /*
             * Tambahkan percobaan secara atomik.
             */
            $verification->campus_email_otp_attempts++;
            $verification->save();

            if (
                !Hash::check(
                    $request->otp,
                    $verification->campus_email_otp_hash
                )
            ) {
                return 'incorrect';
            }

            /*
             * OTP benar, verifikasi email berhasil.
             */
            $verification->update([
                'campus_email_verified_at' => now(),
                'campus_email_otp_hash' => null,
                'campus_email_otp_expires_at' => null,
                'campus_email_otp_sent_at' => null,
                'campus_email_otp_attempts' => 0,
            ]);

            return 'success';
        });

        return match ($result) {
            'missing' => back()->withErrors([
                'otp' => 'Silakan minta kode OTP terlebih dahulu.',
            ]),

            'verified' => back()->with(
                'success',
                'Email kampus sudah terverifikasi.'
            ),

            'invalid_status' => back()->withErrors([
                'otp' => 'Pengajuan verifikasi tidak berada dalam status yang valid.',
            ]),

            'attempts_exceeded' => back()->withErrors([
                'otp' => 'Batas percobaan OTP tercapai. Silakan minta kode baru.',
            ]),

            'expired' => back()->withErrors([
                'otp' => 'Kode OTP sudah kedaluwarsa. Silakan minta kode baru.',
            ]),

            'incorrect' => back()->withErrors([
                'otp' => 'Kode OTP yang kamu masukkan salah.',
            ]),

            default => redirect()
                ->route('account.verification')
                ->with('success', 'Email kampus berhasil diverifikasi!'),
        };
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

        if ($verification->status !== 'pending') {
            return back()->withErrors([
                'otp' => 'Silakan ajukan verifikasi terlebih dahulu.',
            ]);
        }

        if (!$this->sendOtp($verification)) {
            $key = 'resend-otp:' . $request->user()->id;
            $seconds = RateLimiter::availableIn($key);

            return back()->withErrors([
                'otp' => "OTP belum dapat dikirim. Tunggu {$seconds} detik atau coba lagi nanti.",
            ]);
        }

        return back()->with(
            'success',
            'Kode OTP berhasil dikirim.'
        );
    }

    /**
     * Generate, simpan, dan kirim OTP.
     */
    private function sendOtp(StudentVerification $verification): bool
    {
        $key = 'resend-otp:' . $verification->user_id;

        /*
         * Maksimal satu pengiriman setiap 60 detik.
         */
        if (RateLimiter::tooManyAttempts($key, 1)) {
            return false;
        }

        $otp = (string) random_int(100000, 999999);
        $otpHash = Hash::make($otp);

        /*
         * Simpan OTP menggunakan row lock.
         */
        $saved = DB::transaction(function () use ($verification, $otpHash) {
            $lockedVerification = StudentVerification::whereKey(
                $verification->id
            )->lockForUpdate()->first();

            if (
                !$lockedVerification ||
                $lockedVerification->status !== 'pending' ||
                $lockedVerification->campus_email_verified_at
            ) {
                return false;
            }

            $lockedVerification->update([
                'campus_email_otp_hash' => $otpHash,
                'campus_email_otp_expires_at' => now()->addMinutes(5),
                'campus_email_otp_sent_at' => now(),
                'campus_email_otp_attempts' => 0,
            ]);

            return true;
        });

        if (!$saved) {
            return false;
        }

        /*
         * Terapkan cooldown sebelum mengirim email.
         */
        RateLimiter::hit($key, 60);

        try {
            Mail::to($verification->campus_email)
                ->send(new CampusEmailOtpMail($otp));

            return true;
        } catch (Throwable $e) {
            /*
             * Batalkan OTP jika email gagal dikirim.
             */
            DB::transaction(function () use ($verification, $otpHash) {
                $lockedVerification = StudentVerification::whereKey(
                    $verification->id
                )->lockForUpdate()->first();

                /*
                 * Jangan hapus OTP baru jika sudah ada request
                 * lain yang menggantinya.
                 */
                if (
                    $lockedVerification &&
                    $lockedVerification->campus_email_otp_hash === $otpHash
                ) {
                    $lockedVerification->update([
                        'campus_email_otp_hash' => null,
                        'campus_email_otp_expires_at' => null,
                        'campus_email_otp_sent_at' => null,
                        'campus_email_otp_attempts' => 0,
                    ]);
                }
            });

            RateLimiter::clear($key);

            report($e);

            return false;
        }
    }
}
