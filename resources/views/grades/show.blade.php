<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-xl text-gray-800 leading-tight">Detail Nilai</h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="text-lg font-medium text-gray-900">Detail Nilai</h3>
                </div>

                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Siswa</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $grade->student->nisn }} - {{ $grade->student->name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Mata Pelajaran</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $grade->subject->name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Semester</label>
                        <p class="mt-1 text-sm text-gray-900">Semester {{ $grade->semester }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jenis Penilaian</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $grade->grade_type }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nilai</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $grade->score }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Keterangan</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $grade->description ?? '-' }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal Dibuat</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $grade->created_at->format('d M Y H:i') }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Terakhir Diperbarui</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $grade->updated_at->format('d M Y H:i') }}</p>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-3 pt-4">
                        <a href="{{ route('grades.edit', $grade->id) }}" class="inline-flex items-center px-4 h-10 bg-white text-gray-700 border border-gray-200 rounded-lg shadow-sm hover:bg-gray-50">
                            Edit
                        </a>
                        <form action="{{ route('grades.destroy', $grade->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data nilai ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-4 h-10 bg-white text-gray-700 border border-gray-200 rounded-lg shadow-sm hover:bg-gray-50">
                                Hapus
                            </button>
                        </form>
                        <a href="{{ route('grades.index') }}" class="inline-flex items-center px-4 h-10 bg-white text-gray-700 border border-gray-200 rounded-lg shadow-sm hover:bg-gray-50">
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
