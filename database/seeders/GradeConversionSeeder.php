<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Curriculum;
use App\Models\GradeConversion;

class GradeConversionSeeder extends Seeder
{
    public function run(): void
    {
        $curriculums = Curriculum::all();
        
        $conversionRules = [
            ['score_min' => 90, 'score_max' => 100, 'predicate' => 'A', 'description' => 'Sangat Baik', 'passing_score' => 75],
            ['score_min' => 80, 'score_max' => 89, 'predicate' => 'B', 'description' => 'Baik', 'passing_score' => 75],
            ['score_min' => 70, 'score_max' => 79, 'predicate' => 'C', 'description' => 'Cukup', 'passing_score' => 75],
            ['score_min' => 0, 'score_max' => 69, 'predicate' => 'D', 'description' => 'Kurang', 'passing_score' => 75],
        ];

        foreach ($curriculums as $curriculum) {
            foreach ($conversionRules as $rule) {
                GradeConversion::create([
                    'curriculum_id' => $curriculum->id,
                    'score_min' => $rule['score_min'],
                    'score_max' => $rule['score_max'],
                    'predicate' => $rule['predicate'],
                    'description' => $rule['description'],
                    'passing_score' => $rule['passing_score'],
                    'active' => true,
                ]);
            }
        }
    }
}
