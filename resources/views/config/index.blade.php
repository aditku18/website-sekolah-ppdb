@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Konfigurasi Sistem</h1>
                <p class="text-gray-600">Kelola pengaturan kurikulum, bobot penilaian, dan konversi nilai</p>
            </div>
        </div>
    </div>

    <!-- Configuration Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Kurikulum -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center mb-4">
                <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                    <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Kurikulum</h3>
                    <p class="text-sm text-gray-500">3 kurikulum aktif</p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-4">Kelola kurikulum, mapel per jenjang, dan KKM</p>
            <div class="flex items-center justify-between">
                <span class="text-xs text-gray-500">Diperbarui 2 hari lalu</span>
                <a href="{{ route('config.curriculum.index') }}" class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                    Kelola →
                </a>
            </div>
        </div>

        <!-- Bobot Penilaian -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center mb-4">
                <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                    <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Bobot Penilaian</h3>
                    <p class="text-sm text-gray-500">Per kurikulum & jenjang</p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-4">Atur bobot untuk setiap jenis penilaian</p>
            <div class="flex items-center justify-between">
                <span class="text-xs text-gray-500">Diperbarui 1 minggu lalu</span>
                <a href="#" class="text-green-600 hover:text-green-900 text-sm font-medium">
                    Kelola →
                </a>
            </div>
        </div>

        <!-- Konversi Nilai -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center mb-4">
                <div class="flex-shrink-0 bg-yellow-100 rounded-lg p-3">
                    <svg class="h-6 w-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Konversi Nilai</h3>
                    <p class="text-sm text-gray-500">Skala nilai ke predikat</p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-4">Atur konversi angka ke huruf (A, B, C, D)</p>
            <div class="flex items-center justify-between">
                <span class="text-xs text-gray-500">Diperbarui 3 hari lalu</span>
                <a href="#" class="text-yellow-600 hover:text-yellow-900 text-sm font-medium">
                    Kelola →
                </a>
            </div>
        </div>

        <!-- Jenis Penilaian -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center mb-4">
                <div class="flex-shrink-0 bg-purple-100 rounded-lg p-3">
                    <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Jenis Penilaian</h3>
                    <p class="text-sm text-gray-500">15 jenis aktif</p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-4">Kelola tipe-tipe penilaian (formatif/sumatif)</p>
            <div class="flex items-center justify-between">
                <span class="text-xs text-gray-500">Diperbarui 5 hari lalu</span>
                <a href="{{ route('config.assessment.types') }}" class="text-purple-600 hover:text-purple-900 text-sm font-medium">
                    Kelola →
                </a>
            </div>
        </div>

        <!-- Data Sekolah -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center mb-4">
                <div class="flex-shrink-0 bg-red-100 rounded-lg p-3">
                    <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Data Sekolah</h3>
                    <p class="text-sm text-gray-500">5 unit sekolah</p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-4">Kelola informasi sekolah dan identitas</p>
            <div class="flex items-center justify-between">
                <span class="text-xs text-gray-500">Diperbarui 1 bulan lalu</span>
                <a href="{{ route('config.schools') }}" class="text-red-600 hover:text-red-900 text-sm font-medium">
                    Kelola →
                </a>
            </div>
        </div>

        <!-- Tahun Ajaran -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center mb-4">
                <div class="flex-shrink-0 bg-indigo-100 rounded-lg p-3">
                    <svg class="h-6 w-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Tahun Ajaran</h3>
                    <p class="text-sm text-gray-500">2 periode aktif</p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-4">Kelola tahun ajaran dan semester</p>
            <div class="flex items-center justify-between">
                <span class="text-xs text-gray-500">Diperbarui 2 minggu lalu</span>
                <a href="{{ route('config.academic.years') }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                    Kelola →
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="mt-8 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Statistik Konfigurasi</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="text-2xl font-bold text-blue-600">3</div>
                <div class="text-sm text-gray-500">Kurikulum Aktif</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-green-600">15</div>
                <div class="text-sm text-gray-500">Jenis Penilaian</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-yellow-600">45</div>
                <div class="text-sm text-gray-500">Konfigurasi Bobot</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-purple-600">12</div>
                <div class="text-sm text-gray-500">Aturan Konversi</div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="mt-8 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Aktivitas Terbaru</h2>
        <div class="space-y-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="h-8 w-8 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="h-4 w-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900">Admin menambahkan kurikulum baru</div>
                    <div class="text-sm text-gray-500">Kurikulum Merdeka 2024 - 2 hari lalu</div>
                </div>
            </div>
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="h-8 w-8 bg-green-100 rounded-full flex items-center justify-center">
                        <svg class="h-4 w-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900">Update bobot penilaian Kelas X</div>
                    <div class="text-sm text-gray-500">Matematika - 1 minggu lalu</div>
                </div>
            </div>
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="h-8 w-8 bg-yellow-100 rounded-full flex items-center justify-center">
                        <svg class="h-4 w-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900">Edit aturan konversi nilai</div>
                    <div class="text-sm text-gray-500">Kurikulum 2013 - 3 hari lalu</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
