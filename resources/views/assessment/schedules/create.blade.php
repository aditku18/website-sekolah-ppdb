@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Buat Jadwal Penilaian Baru</h1>
                <p class="text-gray-600">Tambahkan jadwal penilaian untuk kelas dan mata pelajaran tertentu</p>
            </div>
            <a href="{{ route('assessment.schedules.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                Kembali
            </a>
        </div>
    </div>

    <!-- Form -->
    <form method="POST" action="{{ route('assessment.schedules.store') }}" class="space-y-6">
        @csrf

        <!-- Basic Information -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Dasar</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kelas *</label>
                    <select name="classroom_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($assignments->groupBy('classroom_id') as $classroomId => $classAssignments)
                        <option value="{{ $classroomId }}">
                            {{ $classAssignments->first()->classroom->name }} - {{ $classAssignments->first()->classroom->grade_level }}
                        </option>
                        @endforeach
                    </select>
                    @error('classroom_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mata Pelajaran *</label>
                    <select name="subject_id" id="subject_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">-- Pilih Mapel --</option>
                    </select>
                    @error('subject_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Penilaian *</label>
                    <select name="assessment_type_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">-- Pilih Jenis --</option>
                        @foreach ($assessmentTypes->groupBy('category') as $category => $types)
                        <optgroup label="{{ $types->first()->category_label }}">
                            @foreach ($types as $type)
                            <option value="{{ $type->id }}">{{ $type->name }} ({{ $type->is_formative ? 'Formatif' : 'Sumatif' }})</option>
                            @endforeach
                        </optgroup>
                        @endforeach
                    </select>
                    @error('assessment_type_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pelaksanaan *</label>
                    <input type="date" name="scheduled_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                    @error('scheduled_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul Penilaian *</label>
                <input type="text" name="title" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: UTS Matematika Semester Ganjil" required>
                @error('title')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Deskripsi opsional tentang penilaian ini"></textarea>
                @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Maksimal *</label>
                <input type="number" name="max_score" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" min="1" max="100" value="100" required>
                @error('max_score')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex items-center justify-end space-x-4">
            <a href="{{ route('assessment.schedules.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                Batal
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                Buat Jadwal
            </button>
        </div>
    </form>
</div>

<script>
// Populate subjects based on classroom selection
document.addEventListener('DOMContentLoaded', function() {
    const assignments = @json($assignments);
    const classroomSelect = document.querySelector('select[name="classroom_id"]');
    const subjectSelect = document.querySelector('select[name="subject_id"]');
    
    classroomSelect.addEventListener('change', function() {
        const classroomId = this.value;
        
        // Clear current options
        subjectSelect.innerHTML = '<option value="">-- Pilih Mapel --</option>';
        
        if (classroomId) {
            // Get subjects for this classroom
            const classroomAssignments = assignments.filter(a => a.classroom_id == classroomId);
            
            classroomAssignments.forEach(assignment => {
                const option = document.createElement('option');
                option.value = assignment.subject_id;
                option.textContent = assignment.subject.name;
                subjectSelect.appendChild(option);
            });
        }
    });
    
    // Set minimum date to today
    const dateInput = document.querySelector('input[name="scheduled_date"]');
    const today = new Date().toISOString().split('T')[0];
    dateInput.setAttribute('min', today);
});
</script>
@endsection
