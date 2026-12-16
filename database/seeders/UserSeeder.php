<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Student;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            User::updateOrCreate(
                ['email' => 'operator@example.com'],
                [
                    'name' => 'Operator Sekolah',
                    'password' => Hash::make('password'),
                    'role' => 'operator',
                    'email_verified_at' => now(),
                ]
            );

            User::updateOrCreate(
                ['email' => 'assessor@example.com'],
                [
                    'name' => 'Asesor Sekolah',
                    'password' => Hash::make('password'),
                    'role' => 'assessor',
                    'email_verified_at' => now(),
                ]
            );

            $this->createStudent('student@example.com', 'Andi Pratama', '20260001');

            for ($i = 1; $i <= 10; $i++) {
                $this->createStudent(
                    "student{$i}@example.com",
                    "student{$i}",
                    (string) (20260001 + $i)
                );
            }
        });
    }

    private function createStudent(string $email, string $name, string $nis): void
    {
        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make('password'),
                'role' => 'student',
                'email_verified_at' => now(),
            ]
        );

        Student::updateOrCreate(
            ['user_id' => $user->id],
            [
                'nis' => $nis,
                'class_name' => 'XII IPA 1',
            ]
        );
    }
}