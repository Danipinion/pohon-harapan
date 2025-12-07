@extends('layouts.app')

@section('content')
    {{-- Hero Section --}}
    <div class="relative bg-slate-900 text-white overflow-hidden py-24 lg:py-32">
        {{-- Background Image with Gradient Overlay --}}
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=1920&q=80"
                alt="Forest" class="h-full w-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-900 via-slate-900/80 to-transparent"></div>
        </div>

        <div class="relative z-10 container mx-auto px-6">
            <div class="max-w-2xl">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-500/30 text-emerald-300 text-sm font-medium mb-6">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    Bersama Menghijaukan Indonesia
                </div>
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold leading-tight mb-6 font-serif">
                    Pulihkan Bumi,<br>
                    <span class="text-emerald-400">Satu Pohon</span> Sekaligus.
                </h1>
                <p class="text-lg md:text-xl text-slate-300 mb-10 leading-relaxed max-w-xl">
                    Platform donasi transparan untuk restorasi hutan. Setiap kontribusi Anda dilacak dan diverifikasi
                    dampaknya bagi lingkungan.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('projects.index') }}"
                        class="bg-emerald-600 text-white px-8 py-4 rounded-full font-semibold text-base hover:bg-emerald-500 transition-all text-center">
                        Mulai Donasi
                    </a>
                    <a href="#impact"
                        class="bg-white/5 backdrop-blur-sm text-white border border-white/10 px-8 py-4 rounded-full font-semibold text-base hover:bg-white/10 transition-all text-center">
                        Lihat Transparansi
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats Strip (Clean & Trustworthy) --}}
    <div id="impact" class="border-b border-slate-200 bg-white">
        <div class="container mx-auto px-6 py-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center md:text-left border-r border-slate-100 last:border-0">
                    <div class="text-3xl font-bold text-slate-900 mb-1 font-serif">{{ number_format($totalTreesPlanted) }}
                    </div>
                    <div class="text-sm text-slate-500 font-medium">Pohon Tertanam</div>
                </div>
                <div class="text-center md:text-left border-r border-slate-100 last:border-0">
                    <div class="text-3xl font-bold text-slate-900 mb-1 font-serif">{{ number_format($totalDonors) }}</div>
                    <div class="text-sm text-slate-500 font-medium">Donatur Tergabung</div>
                </div>
                <div class="text-center md:text-left border-r border-slate-100 last:border-0">
                    <div class="text-3xl font-bold text-slate-900 mb-1 font-serif">
                        {{ number_format($totalTreesPlanted * 25) }}</div>
                    <div class="text-sm text-slate-500 font-medium">kg CO₂ Terserap/Thn</div>
                </div>
                <div class="text-center md:text-left">
                    <div class="text-3xl font-bold text-slate-900 mb-1 font-serif">10+</div>
                    <div class="text-sm text-slate-500 font-medium">Lokasi Proyek</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Active Projects --}}
    <div class="py-24">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4 font-serif">Proyek Mendesak</h2>
                    <p class="text-slate-600 max-w-lg">Bantu kami mencapai target penanaman di lokasi-lokasi kritis berikut
                        ini sebelum terlambat.</p>
                </div>
                <a href="{{ route('projects.index') }}"
                    class="group inline-flex items-center gap-2 text-emerald-700 font-semibold hover:text-emerald-800 transition-colors">
                    Lihat Semua Proyek
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3">
                        </path>
                    </svg>
                </a>
            </div>

            @if (count($activeProjects) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($activeProjects as $project)
                        @include('projects._project_card', ['project' => $project])
                    @endforeach
                </div>
            @else
                <div class="text-center py-12 bg-white rounded-2xl border border-dashed border-slate-300">
                    <p class="text-slate-500">Belum ada proyek aktif saat ini.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Call to Action Section (New) --}}
    <div class="py-20 bg-emerald-900 text-white text-center">
        <div class="container mx-auto px-6 max-w-3xl">
            <h2 class="text-3xl md:text-4xl font-bold mb-6 font-serif">Siap Membuat Perubahan Nyata?</h2>
            <p class="text-emerald-100 mb-8 text-lg">Tidak perlu langkah besar untuk memulai. Satu pohon dari Anda adalah
                napas baru bagi bumi kita.</p>
            <a href="{{ route('projects.index') }}"
                class="inline-block bg-white text-emerald-900 px-8 py-3 rounded-full font-bold hover:bg-emerald-50 transition-colors">
                Tanam Pohon Sekarang
            </a>
        </div>
    </div>
@endsection
