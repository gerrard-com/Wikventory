<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        /** @var array<int, array{nis: string, name: string, role: string}> $teachers */
        $teachers = [
            ['nis' => '90000001', 'name' => 'Elvia', 'role' => 'guru_pembimbing'],
            ['nis' => '90000002', 'name' => 'Sandy', 'role' => 'guru'],
            ['nis' => '90000003', 'name' => 'Laila', 'role' => 'guru'],
            ['nis' => '90000004', 'name' => 'Eji', 'role' => 'guru'],
        ];

        foreach ($teachers as $teacher) {
            User::updateOrCreate(
                ['nis' => $teacher['nis']],
                [
                    'name' => $teacher['name'],
                    'email' => null,
                    'password' => $teacher['nis'],
                    'role' => $teacher['role'],
                ]
            );
        }
    }
}
