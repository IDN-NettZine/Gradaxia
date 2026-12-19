<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
        $profile = $user->studentProfile;

        $studyPrograms = StudyProgram::with('department')
            ->orderBy('name')
            ->get();

        $completedFields = 0;

        if ($profile) {
            $fields = [
                $profile->student_number,
                $profile->study_program_id,
                $profile->phone,
                $profile->enrollment_year,
            ];

            $completedFields = collect($fields)
                ->filter(fn($value) => !is_null($value) && $value !== '')
                ->count();
        }

        $profileProgress = (int) (($completedFields / 4) * 100);

        $verification = $user->studentVerification;

        $identityLocked = $verification &&
            in_array($verification->status, ['pending', 'approved']);

        return view('account.profile.edit', compact(
            'profile',
            'studyPrograms',
            'profileProgress',
            'completedFields',
            'identityLocked'
        ));
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $profile = $user->studentProfile;

        $verification = $user->studentVerification;

        $identityLocked = $verification &&
            in_array($verification->status, ['pending', 'approved']);

        $validated = $request->validate([
            'student_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('student_profiles', 'student_number')
                    ->ignore($profile?->id),
            ],

            'study_program_id' => [
                'required',
                'exists:study_programs,id',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'enrollment_year' => [
                'nullable',
                'integer',
                'min:2000',
                'max:' . (date('Y') + 1),
            ],

            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        if ($identityLocked && $profile) {
            $identityChanged =
                $profile->student_number !== $validated['student_number'] ||
                (int) $profile->study_program_id !== (int) $validated['study_program_id'] ||
                (int) $profile->enrollment_year !== (int) ($validated['enrollment_year'] ?? 0);

            if ($identityChanged) {
                throw ValidationException::withMessages([
                    'student_number' => 'NIM, program studi, dan tahun masuk tidak dapat diubah selama atau setelah proses verifikasi.',
                ]);
            }
        }

        // Data profil mahasiswa.
        $profileData = collect($validated)
            ->except('avatar')
            ->toArray();

        $oldAvatar = $profile?->avatar_path;
        $newAvatar = null;

        // Upload foto profil baru jika tersedia.
        if ($request->hasFile('avatar')) {
            $newAvatar = $request->file('avatar')
                ->store('avatars', 'public');

            $profileData['avatar_path'] = $newAvatar;
        }

        try {
            $user->studentProfile()->updateOrCreate(
                [],
                $profileData
            );
        } catch (\Throwable $exception) {
            // Hapus file baru jika penyimpanan database gagal.
            if ($newAvatar) {
                Storage::disk('public')->delete($newAvatar);
            }

            throw $exception;
        }

        // Hapus foto lama setelah foto baru berhasil disimpan.
        if ($newAvatar && $oldAvatar && $oldAvatar !== $newAvatar) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return redirect()
            ->route('account.profile.edit')
            ->with('success', 'Profil mahasiswa berhasil disimpan.');
    }
}
