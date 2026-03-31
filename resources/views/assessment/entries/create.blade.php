@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Input Nilai</h1>
                <p class="text-gray-600">
                    {{ $schedule->title }} - {{ $schedule->classroom->name }} | {{ $schedule->subject->name }}
                </p>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('assessment.entries.index') }}?classroom_id={{ $schedule->classroom_id }}&subject_id={{ $schedule->subject_id }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    Kembali
                </a>
                <a href="{{ route('assessment.entries.export.template', $schedule->id) }}" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Download Template
                </a>
            </div>
        </div>
    </div>

    <!-- Schedule Info -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-blue-800">Informasi Penilaian</h3>
                <div class="mt-2 text-sm text-blue-700">
                    <p><strong>Jenis:</strong> {{ $schedule->assessmentType->name }} ({{ $schedule->assessmentType->category_label }})</p>
                    <p><strong>Tanggal:</strong> {{ $schedule->scheduled_date->format('d F Y') }}</p>
                    <p><strong>Nilai Maksimal:</strong> {{ $schedule->max_score }}</p>
                    @if($schedule->description)
                    <p><strong>Deskripsi:</strong> {{ $schedule->description }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Grade Entry Form -->
    <form method="POST" action="{{ route('assessment.entries.store', $schedule->id) }}" class="space-y-6">
        @csrf
        
        <!-- Students Table -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">Daftar Siswa ({{ $students->count() }} siswa)</h2>
                    <div class="flex items-center space-x-2">
                        <button type="button" onclick="fillAllScores()" class="px-3 py-1 bg-gray-600 text-white text-sm rounded hover:bg-gray-700 transition-colors">
                            Isi Semua
                        </button>
                        <button type="button" onclick="clearAllScores()" class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700 transition-colors">
                            Hapus Semua
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-12">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIS/NISN</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Siswa</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-32">Nilai</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($students as $index => $student)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $student->nisn ?? $student->nis ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $student->name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="number" 
                                    name="grades[{{ $student->id }}][score]" 
                                    id="score_{{ $student->id }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    min="0" 
                                    max="{{ $schedule->max_score }}" 
                                    step="0.01"
                                    placeholder="0.00"
                                    onchange="validateScore(this, {{ $schedule->max_score }})">
                                <input type="hidden" name="grades[{{ $student->id }}][student_id]" value="{{ $student->id }}">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="text" 
                                    name="grades[{{ $student->id }}][notes]" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Catatan opsional"
                                    maxlength="500">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex items-center justify-end space-x-4">
            <a href="{{ route('assessment.entries.index') }}?classroom_id={{ $schedule->classroom_id }}&subject_id={{ $schedule->subject_id }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                Batal
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                Simpan sebagai Draft
            </button>
        </div>
    </form>
</div>

<script>
function validateScore(input, maxScore) {
    const value = parseFloat(input.value);
    
    if (isNaN(value)) {
        input.value = '';
        return;
    }
    
    if (value < 0) {
        input.value = 0;
    } else if (value > maxScore) {
        input.value = maxScore;
    } else {
        input.value = value.toFixed(2);
    }
}

function fillAllScores() {
    const score = prompt('Masukkan nilai untuk semua siswa:');
    if (score !== null) {
        const numericScore = parseFloat(score);
        if (!isNaN(numericScore)) {
            document.querySelectorAll('input[type="number"]').forEach(input => {
                input.value = numericScore.toFixed(2);
            });
        }
    }
}

function clearAllScores() {
    if (confirm('Apakah Anda yakin ingin menghapus semua nilai?')) {
        document.querySelectorAll('input[type="number"]').forEach(input => {
            input.value = '';
        });
        document.querySelectorAll('input[type="text"]').forEach(input => {
            input.value = '';
        });
    }
}

// Auto-save draft every 30 seconds
setInterval(() => {
    const form = document.querySelector('form');
    const formData = new FormData(form);
    
    // Save to localStorage
    const data = {};
    for (let [key, value] of formData.entries()) {
        data[key] = value;
    }
    localStorage.setItem('grade_draft_{{ $schedule->id }}', JSON.stringify(data));
    
    console.log('Draft saved automatically');
}, 30000);

// Restore draft if exists
window.addEventListener('load', () => {
    const draft = localStorage.getItem('grade_draft_{{ $schedule->id }}');
    if (draft) {
        const data = JSON.parse(draft);
        Object.keys(data).forEach(key => {
            const input = document.querySelector(`[name="${key}"]`);
            if (input) {
                input.value = data[key];
            }
        });
    }
});
</script>
@endsection
