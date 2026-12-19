<?php

namespace Database\Seeders;

use App\Models\Campus;
use App\Models\Department;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AcademicSeeder extends Seeder
{
    public function run(): void
    {
        $campus = Campus::firstOrCreate(
            ['slug' => 'politeknik-caltex-riau'],
            [
                'name' => 'Politeknik Caltex Riau',
                'email_domain' => 'mahasiswa.pcr.ac.id',
                'address' => null,
                'is_active' => true,
            ]
        );

        $departments = [
            'Teknologi Informasi' => [
                [
                    'name' => 'Teknik Informatika',
                    'degree' => 'S.Tr.Kom.',
                    'level' => 'D4',
                ],
                [
                    'name' => 'Sistem Informasi',
                    'degree' => 'S.Tr.Kom.',
                    'level' => 'D4',
                ],
                [
                    'name' => 'Teknologi Rekayasa Komputer',
                    'degree' => 'S.Tr.T.',
                    'level' => 'D4',
                ],
                [
                    'name' => 'Animasi',
                    'degree' => 'S.Tr.Anim.',
                    'level' => 'D4',
                ],
                [
                    'name' => 'Teknik Komputer',
                    'degree' => 'Magister Terapan',
                    'level' => 'S2',
                ],
            ],

            'Teknologi Industri' => [
                [
                    'name' => 'Teknik Elektronika',
                    'degree' => 'S.Tr.T.',
                    'level' => 'D4',
                ],
                [
                    'name' => 'Teknik Listrik',
                    'degree' => 'S.Tr.T.',
                    'level' => 'D4',
                ],
                [
                    'name' => 'Teknik Mesin',
                    'degree' => 'S.Tr.T.',
                    'level' => 'D4',
                ],
                [
                    'name' => 'Teknologi Rekayasa Jaringan Telekomunikasi',
                    'degree' => 'S.Tr.T.',
                    'level' => 'D4',
                ],
                [
                    'name' => 'Teknologi Rekayasa Sistem Elektronika',
                    'degree' => 'S.Tr.T.',
                    'level' => 'D4',
                ],
                [
                    'name' => 'Teknologi Rekayasa Mekatronika',
                    'degree' => 'S.Tr.T.',
                    'level' => 'D4',
                ],
                [
                    'name' => 'Kecerdasan Buatan dan Robotika',
                    'degree' => 'S.Tr.T.',
                    'level' => 'D4',
                ],
            ],

            'Bisnis dan Komunikasi' => [
                [
                    'name' => 'Akuntansi Perpajakan',
                    'degree' => 'S.Tr.Ak.',
                    'level' => 'D4',
                ],
                [
                    'name' => 'Hubungan Masyarakat dan Komunikasi Digital',
                    'degree' => 'S.Tr.I.Kom.',
                    'level' => 'D4',
                ],
                [
                    'name' => 'Bisnis Digital',
                    'degree' => 'S.Tr.Bns.',
                    'level' => 'D4',
                ],
            ],
        ];

        foreach ($departments as $departmentName => $programs) {
            $department = Department::firstOrCreate(
                [
                    'campus_id' => $campus->id,
                    'name' => $departmentName,
                ],
                [
                    'slug' => Str::slug($departmentName),
                ]
            );

            foreach ($programs as $program) {
                StudyProgram::firstOrCreate(
                    [
                        'department_id' => $department->id,
                        'name' => $program['name'],
                    ],
                    [
                        'slug' => Str::slug($program['name']),
                        'degree' => $program['degree'],
                        'level' => $program['level'],
                    ]
                );
            }
        }
    }
}
