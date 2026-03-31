<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-xl text-gray-800 leading-tight">Edit Nilai</h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="text-lg font-medium text-gray-900">Form Edit Nilai</h3>
                </div>

                <form action="{{ route('grades.update', $grade->id) }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Student Select -->
                    <div>
                        <label for="student_id" class="block text-sm font-medium text-gray-700 mb-2">Siswa</label>
                        <select id="student_id" name="student_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-300">
                            <option value="">-- Pilih Siswa --</option>
                            @foreach ($students as $student)
                                <option value="{{ $student->id }}" {{ $grade->student_id == $student->id ? 'selected' : '' }}>{{ $student->nisn }} - {{ $student->name }}</option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Subject Select -->
                    <div>
                        <label for="subject_id" class="block text-sm font-medium text-gray-700 mb-2">Mata Pelajaran</label>
                        <select id="subject_id" name="subject_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-300">
                            <option value="">-- Pilih Mata Pelajaran --</option>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ $grade->subject_id == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                        @error('subject_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Semester -->
                    <div>
                        <label for="semester" class="block text-sm font-medium text-gray-700 mb-2">Semester</label>
                        <select id="semester" name="semester" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-300">
                            <option value="">-- Pilih Semester --</option>
                            <option value="1" {{ $grade->semester == 1 ? 'selected' : '' }}>Semester 1</option>
                            <option value="2" {{ $grade->semester == 2 ? 'selected' : '' }}>Semester 2</option>
                        </select>
                        @error('semester')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Grade Type -->
                    <div>
                        <label for="grade_type" class="block text-sm font-medium text-gray-700 mb-2">Jenis Penilaian</label>
                        <select id="grade_type" name="grade_type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-300">
                            <option value="">-- Pilih Jenis Penilaian --</option>
                            <option value="Ulangan Harian" {{ $grade->grade_type == 'Ulangan Harian' ? 'selected' : '' }}>Ulangan Harian</option>
                            <option value="Tugas" {{ $grade->grade_type == 'Tugas' ? 'selected' : '' }}>Tugas</option>
                            <option value="Praktik" {{ $grade->grade_type == 'Praktik' ? 'selected' : '' }}>Praktik</option>
                            <option value="PTS" {{ $grade->grade_type == 'PTS' ? 'selected' : '' }}>PTS</option>
                            <option value="UTS/US" {{ $grade->grade_type == 'UTS/US' ? 'selected' : '' }}>UTS/US</option>
                        </select>
                        @error('grade_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Score -->
                    <div>
                        <label for="score" class="block text-sm font-medium text-gray-700 mb-2">Nilai (0-100)</label>
                        <input type="number" id="score" name="score" step="0.01" min="0" max="100" value="{{ $grade->score }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-300" />
                        @error('score')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Keterangan (opsional)</label>
                        <textarea id="description" name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-300">{{ $grade->description }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-3 pt-4">
                        <button type="submit" class="inline-flex items-center px-4 h-10 bg-white text-gray-700 border border-gray-200 rounded-lg shadow-sm hover:bg-gray-50">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('grades.index') }}" class="inline-flex items-center px-4 h-10 bg-white text-gray-700 border border-gray-200 rounded-lg shadow-sm hover:bg-gray-50">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
