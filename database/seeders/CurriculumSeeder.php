<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Curriculum;

class CurriculumSeeder extends Seeder
{
    public function run(): void
    {
        $curriculums = [
            [
                'name' => 'Kurikulum Merdeka',
                'code' => 'KM',
                'description' => 'Kurikulum Merdeka - Implementasi 2024',
                'active' => true,
            ],
            [
                'name' => 'Kurikulum 2013',
                'code' => 'K13',
                'description' => 'Kurikulum 2013 - Revisi Terbaru',
                'active' => true,
            ],
            [
                'name' => 'Kurikulum Internal Yayasan',
                'code' => 'KIY',
                'description' => 'Kurikulum khusus yayasan dengan pengembangan lokal',
                'active' => true,
            ],
        ];

        foreach ($curriculums as $curriculum) {
            Curriculum::create($curriculum);
        }
    }
}
