<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateGradeEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'grades' => 'required|array|min:1',
            'grades.*.student_id' => 'required|exists:students,id',
            'grades.*.score' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
                function ($attribute, $value, $fail) {
                    if (round($value, 2) != $value) {
                        $fail('Nilai maksimal 2 digit desimal.');
                    }
                },
            ],
            'grades.*.notes' => 'nullable|string|max:500',
            'grades.*.reason' => 'required_if:grades.*.score,changed|string|max:200',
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
            'grades.*.reason.required_if' => 'Alasan perubahan nilai wajib diisi.',
            'grades.*.reason.string' => 'Alasan harus berupa teks.',
            'grades.*.reason.max' => 'Alasan maksimal 200 karakter.',
        ];
    }

    protected function prepareForValidation()
    {
        if ($this->has('grades')) {
            $grades = $this->input('grades');
            
            foreach ($grades as $key => $grade) {
                if (isset($grade['score'])) {
                    $grades[$key]['score'] = round((float) $grade['score'], 2);
                }
                
                if (isset($grade['notes'])) {
                    $grades[$key]['notes'] = trim($grade['notes']);
                }
                
                if (isset($grade['reason'])) {
                    $grades[$key]['reason'] = trim($grade['reason']);
                }
            }
            
            $this->merge(['grades' => $grades]);
        }
    }
}
