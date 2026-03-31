<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AssessmentType;

class AssessmentTypeSeeder extends Seeder
{
    public function run(): void
    {
        $assessmentTypes = [
            // Pengetahuan - Formatif
            ['name' => 'Tugas', 'code' => 'TGS', 'category' => 'pengetahuan', 'is_formative' => true, 'description' => 'Tugas harian/mandiri'],
            ['name' => 'Quiz', 'code' => 'QUIZ', 'category' => 'pengetahuan', 'is_formative' => true, 'description' => 'Kuis singkat'],
            ['name' => 'Responsi', 'code' => 'RES', 'category' => 'pengetahuan', 'is_formative' => true, 'description' => 'Jawaban lisan/tertulis'],
            
            // Pengetahuan - Sumatif
            ['name' => 'UTS', 'code' => 'UTS', 'category' => 'pengetahuan', 'is_formative' => false, 'description' => 'Ujian Tengah Semester'],
            ['name' => 'UAS', 'code' => 'UAS', 'category' => 'pengetahuan', 'is_formative' => false, 'description' => 'Ujian Akhir Semester'],
            ['name' => 'Ujian Praktik', 'code' => 'PRAK', 'category' => 'pengetahuan', 'is_formative' => false, 'description' => 'Ujian praktikum'],
            
            // Keterampilan
            ['name' => 'Praktikum', 'code' => 'PRK', 'category' => 'keterampilan', 'is_formative' => true, 'description' => 'Kegiatan praktikum'],
            ['name' => 'Presentasi', 'code' => 'PRS', 'category' => 'keterampilan', 'is_formative' => true, 'description' => 'Presentasi individu/kelompok'],
            ['name' => 'Portofolio', 'code' => 'PTF', 'category' => 'keterampilan', 'is_formative' => false, 'description' => 'Kumpulan karya siswa'],
            
            // Sikap/Karakter
            ['name' => 'Disiplin', 'code' => 'DIS', 'category' => 'sikap', 'is_formative' => true, 'description' => 'Penilaian disiplin'],
            ['name' => 'Kerjasama', 'code' => 'KKS', 'category' => 'sikap', 'is_formative' => true, 'description' => 'Penilaian kerjasama tim'],
            ['name' => 'Integritas', 'code' => 'INT', 'category' => 'sikap', 'is_formative' => true, 'description' => 'Penilaian kejujuran'],
            
            // Projek/P5
            ['name' => 'Projek Lintas Mapel', 'code' => 'PJM', 'category' => 'projek', 'is_formative' => false, 'description' => 'Projek lintas mata pelajaran'],
            ['name' => 'Produk Karya', 'code' => 'PKR', 'category' => 'projek', 'is_formative' => false, 'description' => 'Produk karya siswa'],
            ['name' => 'P5', 'code' => 'P5', 'category' => 'projek', 'is_formative' => false, 'description' => 'Profil Pelajar Pancasila'],
        ];

        foreach ($assessmentTypes as $type) {
            AssessmentType::create($type);
        }
    }
}
