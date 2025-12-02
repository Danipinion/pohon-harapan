@extends('layouts.app')

@section('content')
    <div class="bg-gray-900 text-white py-20">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Daftar Proyek</h1>
            <p class="text-gray-400 text-lg max-w-2xl mx-auto">
                Transparansi adalah kunci. Pilih proyek yang ingin Anda dukung dan pantau perkembangannya.
            </p>

            <form action="{{ route('projects.index') }}" method="GET" class="mt-8 max-w-md mx-auto relative">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari lokasi atau nama proyek..."
                    class="w-full bg-white/10 border border-white/20 text-white placeholder-gray-400 rounded-full py-3 px-6 focus:outline-none focus:ring-2 focus:ring-green-500 focus:bg-white/20 transition-all">
                <button type="submit"
                    class="absolute right-2 top-2 bg-green-500 text-white p-2 rounded-full hover:bg-green-400 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <div class="container mx-auto px-6 py-16">
        @if (count($activeProjects) > 0)
            <h2 class="text-2xl font-bold text-gray-900 mb-8 border-l-4 border-green-500 pl-4">Sedang Berlangsung</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                @foreach ($activeProjects as $project)
                    @include('projects._project_card', ['project' => $project])
                @endforeach
            </div>
        @endif

        @if (count($completedProjects) > 0)
            <h2 class="text-2xl font-bold text-gray-900 mb-8 border-l-4 border-blue-500 pl-4">Telah Selesai</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                @foreach ($completedProjects as $project)
                    @include('projects._project_card', ['project' => $project])
                @endforeach
            </div>
        @endif

        @if (count($activeProjects) == 0 && count($completedProjects) == 0)
            <div class="text-center py-20">
                <p class="text-gray-500 text-lg">Tidak ada proyek yang ditemukan.</p>
                <a href="{{ route('projects.index') }}" class="text-green-600 font-semibold mt-2 inline-block">Reset
                    Pencarian</a>
            </div>
        @endif
    </div>
@endsection
