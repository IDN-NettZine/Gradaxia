<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();

        $profile = $user->studentProfile;

        $studyPrograms = StudyProgram::with('department')
            ->orderBy('name')
            ->get();

        // Menghitung kelengkapan profil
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

        return view('account.profile.edit', compact(
            'profile',
            'studyPrograms',
            'profileProgress',
            'completedFields'
        ));
    }

    public function update(Request $request)
    {
        $profile = $request->user()->studentProfile;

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
        ]);

        $request->user()->studentProfile()->updateOrCreate(
            [],
            $validated
        );

        return redirect()
            ->route('account.profile.edit')
            ->with('success', 'Profil mahasiswa berhasil disimpan.');
    }
}
