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
        if (!$request->user()) {
            return redirect()->route('login');
        }

        $profile = $request->user()->studentProfile;

        $studyPrograms = StudyProgram::with('department')
            ->orderBy('name')
            ->get();

        return view('account.profile.edit', compact(
            'profile',
            'studyPrograms'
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
            ->route('account.dashboard')
            ->with('success', 'Profil mahasiswa berhasil disimpan.');
    }
}
