@extends('layouts.app')

@section('content')
    {{-- Header & Search Section --}}
    <div class="bg-slate-900 pt-20 pb-24 relative overflow-hidden">
        {{-- Background Accents --}}
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0">
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl"></div>
            <div class="absolute top-1/2 right-0 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-6 font-serif">
                Jelajahi Kampanye Alam
            </h1>
            <p class="text-slate-300 text-lg max-w-2xl mx-auto mb-10 leading-relaxed">
                Temukan aksi nyata di berbagai lokasi. Pilih proyek yang menyentuh hati Anda dan jadilah bagian dari
                pemulihan bumi.
            </p>

            {{-- Search Form --}}
            <form action="{{ route('projects.index') }}" method="GET" class="max-w-xl mx-auto relative group">
                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-slate-400 group-focus-within:text-emerald-500 transition-colors" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" name="search" value="{{ $search ?? '' }}"
                    placeholder="Cari lokasi, judul, atau mitra..."
                    class="w-full bg-white/10 backdrop-blur-md border border-white/20 text-white placeholder-slate-400 rounded-full py-4 pl-12 pr-32 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white/20 transition-all shadow-lg">

                <div class="absolute right-2 top-2">
                    <button type="submit"
                        class="bg-emerald-600 text-white px-6 py-2 rounded-full font-medium hover:bg-emerald-500 transition-colors shadow-lg shadow-emerald-900/20">
                        Cari
                    </button>
                </div>
            </form>

            @if ($search)
                <div class="mt-4 text-sm text-slate-400">
                    Menampilkan hasil untuk "<span class="text-white font-semibold">{{ $search }}</span>"
                    <a href="{{ route('projects.index') }}"
                        class="ml-2 text-emerald-400 hover:text-emerald-300 underline underline-offset-2">Reset</a>
                </div>
            @endif
        </div>
    </div>

    <div class="container mx-auto px-6 py-16 space-y-20">

        {{-- 1. PROYEK SEDANG BERJALAN (Active) --}}
        @if ($activeProjects->count() > 0)
            <section>
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-1.5 h-8 bg-emerald-500 rounded-full"></div>
                    <h2 class="text-2xl font-bold text-slate-900 font-serif">Sedang Berlangsung</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($activeProjects as $project)
                        @include('projects._project_card', ['project' => $project])
                    @endforeach
                </div>
            </section>
        @endif

        {{-- 2. PROYEK AKAN DATANG (Pending) --}}
        @if ($pendingProjects->count() > 0)
            <section>
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-1.5 h-8 bg-yellow-400 rounded-full"></div>
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900 font-serif">Segera Hadir</h2>
                        <p class="text-slate-500 text-sm mt-1">Kampanye ini sedang dalam tahap persiapan.</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($pendingProjects as $project)
                        {{-- Kartu Versi Pending (Sedikit berbeda opacitynya) --}}
                        <div class="opacity-75 hover:opacity-100 transition-opacity">
                            @include('projects._project_card', ['project' => $project])
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- 3. PROYEK SELESAI (Completed) --}}
        @if ($completedProjects->count() > 0)
            <section>
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-1.5 h-8 bg-blue-500 rounded-full"></div>
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900 font-serif">Telah Selesai</h2>
                        <p class="text-slate-500 text-sm mt-1">Target tercapai! Terima kasih atas kontribusi Anda.</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($completedProjects as $project)
                        @include('projects._project_card', ['project' => $project])
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Empty State (Jika tidak ada hasil sama sekali) --}}
        @if ($projects->isEmpty())
            <div class="text-center py-20 bg-slate-50 rounded-3xl border border-dashed border-slate-200">
                <div
                    class="w-16 h-16 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-slate-900 mb-2">Tidak ditemukan proyek</h3>
                <p class="text-slate-500 max-w-md mx-auto">
                    Kami tidak menemukan proyek dengan kata kunci "<span
                        class="font-medium text-slate-800">{{ $search }}</span>". Coba gunakan kata kunci lain atau
                    lihat semua proyek.
                </p>
                <a href="{{ route('projects.index') }}"
                    class="inline-block mt-6 text-emerald-600 font-semibold hover:text-emerald-700">
                    Lihat Semua Proyek &rarr;
                </a>
            </div>
        @endif

    </div>
@endsection
