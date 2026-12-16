<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Student;
use App\Models\Application;
use App\Services\AssessmentService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $service = app(AssessmentService::class);
        $password = Hash::make('password');

        // Dokumen PNG sintetis untuk demonstrasi.
        $documentPath = 'sktm/dummy.png';

        Storage::disk('local')->put(
            $documentPath,
            base64_decode(
                'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aP9sAAAAASUVORK5CYII='
            )
        );

        DB::transaction(function () use ($service, $password, $documentPath) {

            for ($i = 1; $i <= 1000; $i++) {

                $user = User::firstOrCreate(
                    ['email' => "siswa{$i}@example.com"],
                    [
                        'name' => fake()->name(),
                        'password' => $password,
                        'role' => 'student',
                    ]
                );

                $student = Student::firstOrCreate(
                    ['user_id' => $user->id],
                    [
                        'nis' => '2027'.str_pad($i, 5, '0', STR_PAD_LEFT),
                        'class_name' => fake()->randomElement([
                            'X A', 'XI A', 'XII A'
                        ]),
                    ]
                );

                $application = Application::firstOrCreate(
                    ['student_id' => $student->id],
                    [
                        'parent_income' => fake()->numberBetween(5, 60) * 100000,
                        'dependents' => fake()->numberBetween(1, 6),
                        'parent_job' => fake()->randomElement([
                            'unemployed',
                            'irregular',
                            'self_employed',
                            'permanent',
                        ]),
                        'house_status' => fake()->randomElement([
                            'shared',
                            'rented',
                            'owned',
                        ]),
                        'sktm_path' => $documentPath,
                        'status' => 'submitted',
                    ]
                );

                if ($application->wasRecentlyCreated && $i % 3 !== 0) {
                    $result = $service->calculate($application);

                    $application->assessment()->create([
                        ...$result,
                        'assessed_at' => now(),
                    ]);

                    $application->update([
                        'status' => $result['recommendation'],
                    ]);
                }
            }
        });
    }
}