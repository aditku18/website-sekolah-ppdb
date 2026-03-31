<?php

namespace App\Services;

use App\Models\GradeConversion;
use App\Models\Curriculum;

class GradeConversionService
{
    public function convertScore($score, $curriculumId)
    {
        $conversion = GradeConversion::where('curriculum_id', $curriculumId)
            ->where('score_min', '<=', $score)
            ->where('score_max', '>=', $score)
            ->where('active', true)
            ->first();

        if (!$conversion) {
            return [
                'predicate' => null,
                'description' => 'Tidak ada konversi',
                'passed' => false,
            ];
        }

        return [
            'predicate' => $conversion->predicate,
            'description' => $conversion->description,
            'passed' => $score >= $conversion->passing_score,
        ];
    }

    public function getConversionRules($curriculumId)
    {
        return GradeConversion::where('curriculum_id', $curriculumId)
            ->where('active', true)
            ->orderBy('score_min', 'desc')
            ->get();
    }

    public function createConversionRules($curriculumId, $rules)
    {
        foreach ($rules as $rule) {
            GradeConversion::create([
                'curriculum_id' => $curriculumId,
                'score_min' => $rule['score_min'],
                'score_max' => $rule['score_max'],
                'predicate' => $rule['predicate'],
                'description' => $rule['description'],
                'passing_score' => $rule['passing_score'] ?? 70.00,
                'active' => true,
            ]);
        }
    }

    public function updateConversionRule($conversionId, $data)
    {
        $conversion = GradeConversion::findOrFail($conversionId);
        $conversion->update($data);
        return $conversion;
    }

    public function deleteConversionRule($conversionId)
    {
        $conversion = GradeConversion::findOrFail($conversionId);
        $conversion->delete();
        return true;
    }

    public function getGradeDistribution($curriculumId, $scores)
    {
        $distribution = [
            'A' => 0,
            'B' => 0,
            'C' => 0,
            'D' => 0,
        ];

        foreach ($scores as $score) {
            $conversion = $this->convertScore($score, $curriculumId);
            if ($conversion['predicate']) {
                $distribution[$conversion['predicate']]++;
            }
        }

        return $distribution;
    }

    public function calculateMasteryLevel($score, $kkm)
    {
        if ($score >= $kkm + 15) {
            return 'Sangat Menguasai';
        } elseif ($score >= $kkm + 5) {
            return 'Menguasai';
        } elseif ($score >= $kkm) {
            return 'Mulai Menguasai';
        } else {
            return 'Belum Menguasai';
        }
    }

    public function generateNarrative($studentId, $subjectId, $scores, $curriculumId)
    {
        $average = collect($scores)->avg();
        $conversion = $this->convertScore($average, $curriculumId);
        
        $narratives = [
            'A' => [
                'strengths' => 'Siswa menunjukkan pemahaman yang sangat baik dan konsisten dalam semua aspek pembelajaran.',
                'improvements' => 'Terus dipertahankan dan dikembangkan dengan memberikan tantangan lebih tinggi.',
                'recommendations' => 'Dianjurkan untuk mengikuti program pengayaan dan kompetisi tingkat lanjut.'
            ],
            'B' => [
                'strengths' => 'Siswa menunjukkan pemahaman yang baik pada sebagian besar materi pembelajaran.',
                'improvements' => 'Perlu ditingkatkan pada aspek yang masih kurang maksimal.',
                'recommendations' => 'Dianjurkan untuk lebih banyak latihan soal aplikasi.'
            ],
            'C' => [
                'strengths' => 'Siswa telah mencapai kompetensi minimum yang ditetapkan.',
                'improvements' => 'Perlu peningkatan signifikan dalam pemahaman konsep dasar.',
                'recommendations' => 'Dianjurkan untuk mengikuti program remedial dan bimbingan intensif.'
            ],
            'D' => [
                'strengths' => 'Siswa menunjukkan usaha dalam pembelajaran namun belum mencapai kompetensi.',
                'improvements' => 'Perlu perhatian khusus dan pendampingan intensif.',
                'recommendations' => 'Dianjurkan untuk program remedial dan konsultasi dengan guru bimbingan.'
            ]
        ];

        return $narratives[$conversion['predicate']] ?? [
            'strengths' => 'Penilaian belum dapat dikonversi.',
            'improvements' => 'Perlu evaluasi ulang sistem penilaian.',
            'recommendations' => 'Hubungi administrator sistem.'
        ];
    }
}
