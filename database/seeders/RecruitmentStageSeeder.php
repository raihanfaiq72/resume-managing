<?php

namespace Database\Seeders;

use App\Models\CvBatches;
use Illuminate\Database\Seeder;

class RecruitmentStageSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['name' => 'Applied', 'color' => '#6b7280', 'position' => 0],
            ['name' => 'Screening', 'color' => '#3b82f6', 'position' => 1],
            ['name' => 'Interview', 'color' => '#f59e0b', 'position' => 2],
            ['name' => 'Offer', 'color' => '#8b5cf6', 'position' => 3],
            ['name' => 'Hired', 'color' => '#22c55e', 'position' => 4],
            ['name' => 'Rejected', 'color' => '#ef4444', 'position' => 5],
        ];

        foreach (CvBatches::all() as $batch) {
            if ($batch->stages()->count() === 0) {
                foreach ($defaults as $stage) {
                    $batch->stages()->create($stage);
                }
            }
        }
    }
}
