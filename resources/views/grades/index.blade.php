@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Nilai</h2>
@endsection

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <!-- Hero Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl shadow-lg p-6 mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="text-white">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Data Nilai</h1>
                    <p class="mt-1 text-indigo-100 text-sm">Kelola data nilai siswa, import/export, dan aksi langsung dari daftar.</p>
                </div>
                <div class="mt-4 sm:mt-0 sm:ml-6 flex items-center space-x-3">
                    <a href="{{ route('grades.create') }}" class="inline-flex items-center gap-2 px-4 h-10 text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 font-semibold rounded-lg shadow-sm transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Add
                    </a>
                    <a href="{{ route('grades.input-by-class') }}" class="inline-flex items-center gap-2 px-4 h-10 bg-white text-gray-700 border border-gray-200 hover:bg-gray-50 font-semibold rounded-lg shadow-sm transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Input Per Kelas
                    </a>
                    <form id="import_form_header" action="{{ route('grades.import') }}" method="POST" enctype="multipart/form-data" class="inline-block">
                        @csrf
                        <label for="import_file_header" class="inline-flex items-center gap-2 px-4 h-10 bg-white text-gray-700 rounded-lg border border-gray-200 shadow-sm hover:bg-gray-50 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1M4 7h16"></path></svg>
                            Import
                        </label>
                        <input type="file" name="file" id="import_file_header" accept=".csv,.xlsx,.xls,.txt" class="hidden">
                    </form>
                    <a href="{{ route('grades.export') }}" class="inline-flex items-center gap-2 px-4 h-10 bg-white text-gray-700 rounded-lg border border-gray-200 shadow-sm hover:bg-gray-50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v12m0 0l4-4m-4 4l-4-4M21 21H3"></path></svg>
                        Export
                    </a>
                </div>
            </div>
        </div>

        <!-- Toast Notifications (fixed, non-blocking) -->
        <div id="toast-container" class="fixed top-5 right-5 z-50 space-y-3">
            @if(session('success'))
                <div class="toast-item flex items-start gap-3 max-w-sm w-full bg-white shadow-md rounded-lg border border-green-100 p-3 ring-1 ring-green-200">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-green-600" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                    </div>
                    <button type="button" class="ml-2 text-green-500 hover:text-green-700 close-toast">✕</button>
                </div>
            @endif

            @if(session('error'))
                <div class="toast-item flex items-start gap-3 max-w-sm w-full bg-white shadow-md rounded-lg border border-red-100 p-3 ring-1 ring-red-200">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-red-600" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.516 9.819c.75 1.334-.213 2.982-1.742 2.982H4.483c-1.53 0-2.492-1.648-1.742-2.982L8.257 3.1zM11 11a1 1 0 10-2 0 1 1 0 002 0zm-1-4a1 1 0 00-.993.883L9 8v3a1 1 0 001.993.117L11 11V8a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                    </div>
                    <button type="button" class="ml-2 text-red-500 hover:text-red-700 close-toast">✕</button>
                </div>
            @endif

            @if($errors->any())
                <div class="toast-item flex items-start gap-3 max-w-sm w-full bg-white shadow-md rounded-lg border border-yellow-100 p-3 ring-1 ring-yellow-200">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-yellow-600" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.516 9.819c.75 1.334-.213 2.982-1.742 2.982H4.483c-1.53 0-2.492-1.648-1.742-2.982L8.257 3.1zM11 11a1 1 0 10-2 0 1 1 0 002 0zm-1-4a1 1 0 00-.993.883L9 8v3a1 1 0 001.993.117L11 11V8a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-yellow-800">Terjadi beberapa kesalahan:</p>
                        <ul class="mt-1 text-xs text-yellow-700 list-disc list-inside">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" class="ml-2 text-yellow-500 hover:text-yellow-700 close-toast">✕</button>
                </div>
            @endif
        </div>

        <!-- Controls: Search + Filters -->
        <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                <form action="{{ route('grades.index') }}" method="GET" class="flex-1 flex items-center gap-3">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa atau mata pelajaran..." class="block w-full pl-10 pr-3 py-2.5 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-300 transition" />
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit" class="inline-flex items-center px-4 h-10 bg-white text-gray-700 border border-gray-200 rounded-lg shadow-sm hover:bg-gray-50 transition">
                            Cari
                        </button>
                        <a href="{{ route('grades.index') }}" class="inline-flex items-center px-4 h-10 bg-white text-gray-700 rounded-lg border border-gray-200 shadow-sm hover:bg-gray-50">
                            Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Daftar Nilai</h3>
                <p class="text-sm text-gray-500">Total: <span class="font-semibold text-gray-700">{{ $grades->total() ? $grades->total() : $grades->count() }}</span></p>
            </div>

            <div class="overflow-x-auto">
                <div class="max-h-96 overflow-y-auto">
                    <table class="min-w-full w-full table-fixed border-collapse border border-gray-200 bg-white">
                        <thead>
                            <tr>
                                <th class="w-2/6 px-3 py-2 text-left text-xs font-semibold uppercase bg-indigo-600 text-white border-b border-indigo-700 sticky top-0 z-10">Siswa</th>
                                <th class="w-2/6 px-3 py-2 text-left text-xs font-semibold uppercase bg-indigo-600 text-white border-b border-indigo-700 sticky top-0 z-10">Mata Pelajaran</th>
                                <th class="w-1/6 px-3 py-2 text-left text-xs font-semibold uppercase bg-indigo-600 text-white border-b border-indigo-700 sticky top-0 z-10">Semester</th>
                                <th class="w-1/6 px-3 py-2 text-left text-xs font-semibold uppercase bg-indigo-600 text-white border-b border-indigo-700 sticky top-0 z-10">Nilai</th>
                                <th class="w-1/6 px-3 py-2 text-center text-xs font-semibold uppercase bg-indigo-600 text-white border-b border-indigo-700 sticky top-0 z-10">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse ($grades as $grade)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-2 text-sm font-medium text-gray-900 border-b border-gray-200">
                                        <div class="min-w-0">
                                            <div class="text-sm font-semibold text-gray-900 max-w-[220px] truncate">{{ $grade->student->name }}</div>
                                            <div class="text-xs text-gray-400">NISN: <span class="text-gray-600">{{ $grade->student->nisn }}</span></div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2 text-sm text-gray-600 border-b border-gray-200">{{ $grade->subject->name }}</td>
                                    <td class="px-3 py-2 text-sm text-gray-600 border-b border-gray-200">{{ $grade->semester }}</td>
                                    <td class="px-3 py-2 text-sm text-gray-600 border-b border-gray-200">
                                        <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full 
                                            @if($grade->score >= 80) bg-green-100 text-green-800
                                            @elseif($grade->score >= 70) bg-blue-100 text-blue-800
                                            @elseif($grade->score >= 60) bg-yellow-100 text-yellow-800
                                            @else bg-red-100 text-red-800 @endif">
                                            {{ $grade->score }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 text-center text-sm font-medium border-b border-gray-200">
                                        <div class="inline-flex items-center space-x-1">
                                            <a href="{{ route('grades.show', $grade->id) }}" title="Lihat" class="inline-flex items-center justify-center w-8 h-8 rounded-md bg-white border border-gray-200 text-gray-700 hover:bg-gray-50">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5s2.732 2.943 7.523 5 12c1.274 0 2.492.523 4.523 5 12 0 1.274 4.523 5 12 0 4.523 5 12 0 2.492-5.523 7z"/></svg>
                                            </a>
                                            <a href="{{ route('grades.edit', $grade->id) }}" title="Edit" class="inline-flex items-center justify-center w-8 h-8 rounded-md bg-white border border-gray-200 text-gray-700 hover:bg-gray-50">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 11l6 6L20 12l-6-6-11 11z"/></svg>
                                            </a>
                                            <form action="{{ route('grades.destroy', $grade->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data nilai ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Hapus" class="inline-flex items-center justify-center w-8 h-8 rounded-md bg-white border border-gray-200 text-gray-700 hover:bg-gray-50">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center border border-gray-100">
                                        <svg class="mx-auto h-14 w-14 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                        </svg>
                                        <p class="mt-4 text-lg font-semibold text-gray-700">Tidak ada data nilai yang ditemukan.</p>
                                        <p class="mt-2 text-sm text-gray-500">Mulai dengan menambahkan data nilai baru untuk mengisi daftar.</p>
                                        <div class="mt-4">
                                            <a href="{{ route('grades.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                                Tambah Nilai Baru
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            @if(method_exists($grades, 'links') && $grades->hasPages())
                <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-100 sm:px-6">
                    {{ $grades->links() }}
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // auto-hide toasts after 4s
            const toasts = document.querySelectorAll('#toast-container .toast-item');
            toasts.forEach(t => {
                setTimeout(() => t.classList.add('opacity-0','transition','duration-500'), 4000);
            });
            // close buttons
            document.querySelectorAll('#toast-container .close-toast').forEach(btn => {
                btn.addEventListener('click', function () {
                    const p = this.closest('.toast-item');
                    if (p) p.remove();
                });
            });
        });
    </script>
</div>
@endsection
