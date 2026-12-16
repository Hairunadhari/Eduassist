<?php

namespace App\Services;

use App\Models\Application;

class AssessmentService
{
    public function calculate(Application $application): array
    {
        $incomeScore = match (true) {
            $application->parent_income <= 1000000 => 100,
            $application->parent_income <= 2000000 => 80,
            $application->parent_income <= 3000000 => 60,
            $application->parent_income <= 4000000 => 40,
            default => 20,
        };

        $dependentScore = min(
            $application->dependents * 20,
            100
        );

        $jobScore = match ($application->parent_job) {
            'unemployed' => 100,
            'irregular' => 80,
            'self_employed' => 60,
            'permanent' => 40,
        };

        $houseScore = match ($application->house_status) {
            'shared' => 100,
            'rented' => 80,
            'owned' => 40,
        };

        $details = [
            'income' => $incomeScore * 0.40,
            'dependents' => $dependentScore * 0.25,
            'job' => $jobScore * 0.20,
            'house' => $houseScore * 0.15,
        ];

        $total = round(array_sum($details), 2);

        return [
            'score_details' => $details,
            'total_score' => $total,
            'recommendation' => $total >= 70
                ? 'recommended'
                : 'under_review',
        ];
    }
}
