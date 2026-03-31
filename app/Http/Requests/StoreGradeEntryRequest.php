<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGradeEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'grades' => 'required|array|min:1',
            'grades.*.student_id' => [
                'required',
                'exists:students,id',
                function ($attribute, $value, $fail) {
                    // Check if student is active in the classroom
                    $scheduleId = $this->route('schedule');
                    $schedule = \App\Models\AssessmentSchedule::find($scheduleId);
                    
                    if (!$schedule) {
                        return $fail('Jadwal penilaian tidak ditemukan.');
                    }

                    $isActive = \App\Models\ClassroomStudent::where('student_id', $value)
                        ->where('classroom_id', $schedule->classroom_id)
                        ->where('status', 'active')
                        ->exists();

                    if (!$isActive) {
                        $fail('Siswa tidak aktif di kelas ini.');
                    }
                },
            ],
            'grades.*.score' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
                function ($attribute, $value, $fail) {
                    // Check if score is within allowed decimal places
                    if (round($value, 2) != $value) {
                        $fail('Nilai maksimal 2 digit desimal.');
                    }
                },
            ],
            'grades.*.notes' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'grades.required' => 'Data nilai wajib diisi.',
            'grades.min' => 'Minimal harus ada 1 data nilai.',
            'grades.*.student_id.required' => 'ID siswa wajib diisi.',
            'grades.*.student_id.exists' => 'Siswa tidak ditemukan.',
            'grades.*.score.required' => 'Nilai wajib diisi.',
            'grades.*.score.numeric' => 'Nilai harus berupa angka.',
            'grades.*.score.min' => 'Nilai minimal 0.',
            'grades.*.score.max' => 'Nilai maksimal 100.',
            'grades.*.notes.string' => 'Catatan harus berupa teks.',
            'grades.*.notes.max' => 'Catatan maksimal 500 karakter.',
        ];
    }

    protected function prepareForValidation()
    {
        // Clean and format input data
        if ($this->has('grades')) {
            $grades = $this->input('grades');
            
            foreach ($grades as $key => $grade) {
                // Format score to 2 decimal places
                if (isset($grade['score'])) {
                    $grades[$key]['score'] = round((float) $grade['score'], 2);
                }
                
                // Trim notes
                if (isset($grade['notes'])) {
                    $grades[$key]['notes'] = trim($grade['notes']);
                }
            }
            
            $this->merge(['grades' => $grades]);
        }
    }
}
