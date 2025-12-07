@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-500">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                        </path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="mb-2 text-sm font-medium text-gray-600">Kelola Proyek</p>
                    <p class="text-lg font-semibold text-gray-700">Akses Cepat</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.projects.create') }}"
                    class="text-green-600 hover:text-green-800 text-sm font-medium">Buat Proyek Baru &rarr;</a>
            </div>
        </div>

    </div>

    <div class="mt-8">
        <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Selamat Datang, Admin!</h3>
        <div class="bg-white shadow overflow-hidden sm:rounded-md p-6">
            <p class="text-gray-600">Gunakan sidebar di sebelah kiri untuk mengelola data proyek, memantau donasi, dan
                memperbarui kabar terbaru (progress) dari setiap kampanye penanaman pohon.</p>
        </div>
    </div>
@endsection
