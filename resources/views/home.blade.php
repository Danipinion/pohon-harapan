@extends('layouts.app')

@section('content')
    {{-- Hero Section --}}
    <div class="relative bg-gray-900 text-white overflow-hidden h-[600px] flex items-center">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=1920&q=80"
                alt="Forest" class="h-full w-full object-cover opacity-50">
            <div class="absolute inset-0 bg-linear-to-t from-gray-900 via-transparent to-transparent"></div>
        </div>

        <div class="relative container mx-auto px-6 text-center max-w-4xl  mt-10">
            <h1 class="text-5xl md:text-7xl font-bold tracking-tight mb-6 leading-tight">
                Pulihkan Bumi,<br>Satu Pohon Sekaligus
            </h1>
            <p class="text-xl text-gray-300 mb-10 max-w-2xl mx-auto leading-relaxed">
                Bergabunglah dengan gerakan global untuk penghijauan. Kontribusi kecil Anda menciptakan dampak besar bagi
                masa depan kita.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('projects.index') }}"
                    class="bg-green-500 text-white px-8 py-4 rounded-full font-bold text-lg hover:bg-green-400 transition-all shadow-lg hover:shadow-green-500/30">
                    Donasi Pohon
                </a>
                <a href="#impact"
                    class="bg-white/10 backdrop-blur-sm text-white border border-white/20 px-8 py-4 rounded-full font-bold text-lg hover:bg-white/20 transition-all">
                    Lihat Dampak
                </a>
            </div>
        </div>
    </div>

    {{-- Stats Section --}}
    <div id="impact" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center">
                <div class="p-8 bg-gray-50 rounded-2xl border border-gray-100">
                    <div class="text-green-600 font-bold text-5xl mb-2">{{ number_format($totalTreesPlanted) }}</div>
                    <div class="text-gray-600 font-medium uppercase tracking-wide text-sm">Pohon Tertanam</div>
                </div>
                <div class="p-8 bg-gray-50 rounded-2xl border border-gray-100">
                    <div class="text-blue-600 font-bold text-5xl mb-2">{{ number_format($totalDonors) }}</div>
                    <div class="text-gray-600 font-medium uppercase tracking-wide text-sm">Donatur Bergabung</div>
                </div>
                <div class="p-8 bg-gray-50 rounded-2xl border border-gray-100">
                    <div class="text-teal-600 font-bold text-5xl mb-2">{{ number_format($totalTreesPlanted * 25) }}</div>
                    <div class="text-gray-600 font-medium uppercase tracking-wide text-sm">kg CO₂ Terserap/Tahun</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Active Projects Preview --}}
    <div class="py-24 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900">Proyek Mendesak</h2>
                    <p class="text-gray-600 mt-2">Bantu kami mencapai target penanaman di lokasi ini.</p>
                </div>
                <a href="{{ route('projects.index') }}"
                    class="text-green-600 font-semibold hover:text-green-700 flex items-center gap-1">
                    Lihat Semua <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach ($activeProjects as $project)
                    @include('projects._project_card', ['project' => $project])
                @endforeach
            </div>
        </div>
    </div>
@endsection
