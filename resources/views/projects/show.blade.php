@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Navigation --}}
    <div class="bg-slate-50 border-b border-slate-200">
        <div class="container mx-auto px-6 py-4">
            <nav class="flex text-sm font-medium text-slate-500 space-x-2">
                <a href="{{ route('home') }}" class="hover:text-emerald-600 transition-colors">Beranda</a>
                <span>&rsaquo;</span>
                <a href="{{ route('projects.index') }}" class="hover:text-emerald-600 transition-colors">Proyek</a>
                <span>&rsaquo;</span>
                <span class="text-slate-900 truncate max-w-xs">{{ $project->title }}</span>
            </nav>
        </div>
    </div>

    <div class="container mx-auto px-6 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

            {{-- KOLOM KIRI: Konten Utama --}}
            <div class="lg:col-span-2">
                {{-- Hero Image --}}
                <div class="rounded-2xl overflow-hidden shadow-sm border border-slate-100 mb-8 aspect-video relative group">
                    <img src="{{ $project->image_url ?? 'https://placehold.co/800x450/e2e8f0/475569?text=Project+Image' }}"
                        alt="{{ $project->title }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent opacity-60"></div>
                    <div class="absolute bottom-6 left-6 text-white">
                        <div
                            class="flex items-center gap-2 mb-2 text-emerald-300 font-medium uppercase tracking-wider text-sm">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            {{ $project->location }}
                        </div>
                    </div>
                </div>

                {{-- Header Judul --}}
                <h1 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4 font-serif leading-tight">
                    {{ $project->title }}
                </h1>
                <div class="flex items-center gap-4 text-slate-500 text-sm mb-8 pb-8 border-b border-slate-200">
                    <div class="flex items-center gap-2">
                        <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-2.5 py-0.5 rounded">Mitra
                            Verified</span>
                        <span class="font-medium text-slate-700">{{ $project->partner_name }}</span>
                    </div>
                    <span>&bull;</span>
                    <span>Dibuat {{ \Carbon\Carbon::parse($project->created_at)->format('d M Y') }}</span>
                </div>

                {{-- Tab Navigasi (Cerita & Update) --}}
                <div class="mb-6" x-data="{ tab: 'story' }">
                    <div class="flex border-b border-slate-200 mb-6">
                        <button @click="tab = 'story'"
                            :class="{ 'border-emerald-600 text-emerald-700': tab === 'story', 'border-transparent text-slate-500 hover:text-slate-700': tab !== 'story' }"
                            class="px-6 py-3 border-b-2 font-medium text-sm transition-colors focus:outline-none">
                            Cerita Kampanye
                        </button>
                        <button @click="tab = 'updates'"
                            :class="{ 'border-emerald-600 text-emerald-700': tab === 'updates', 'border-transparent text-slate-500 hover:text-slate-700': tab !== 'updates' }"
                            class="px-6 py-3 border-b-2 font-medium text-sm transition-colors focus:outline-none flex items-center gap-2">
                            Kabar Terbaru
                            @if (count($project->projectUpdates ?? []) > 0)
                                <span
                                    class="bg-slate-100 text-slate-600 py-0.5 px-2 rounded-full text-xs">{{ count($project->projectUpdates) }}</span>
                            @endif
                        </button>
                    </div>

                    {{-- Konten Cerita --}}
                    <div x-show="tab === 'story'"
                        class="prose prose-slate prose-lg max-w-none text-slate-600 leading-relaxed">
                        {{-- Menggunakan {!! !!} karena body biasanya HTML dari Rich Text Editor --}}
                        @if (is_array($project->body))
                            {{-- Fallback jika body tersimpan sebagai array JSON --}}
                            <p>{{ $project->short_description }}</p>
                            <div class="bg-yellow-50 p-4 rounded-lg text-sm text-yellow-800 border border-yellow-200">
                                Konten lengkap sedang dimuat...
                            </div>
                        @else
                            {!! $project->body !!}
                        @endif
                    </div>

                    {{-- Konten Updates --}}
                    <div x-show="tab === 'updates'" style="display: none;">
                        @forelse($project->projectUpdates ?? [] as $update)
                            <div class="relative pl-8 pb-8 border-l border-slate-200 last:border-0 last:pb-0">
                                <div
                                    class="absolute -left-1.5 top-0 w-3 h-3 bg-emerald-500 rounded-full border-2 border-white ring-2 ring-emerald-100">
                                </div>
                                <span
                                    class="text-xs text-slate-400 font-mono mb-1 block">{{ \Carbon\Carbon::parse($update->created_at)->format('d M Y') }}</span>
                                <h3 class="text-lg font-bold text-slate-800 mb-2">{{ $update->title }}</h3>
                                <p class="text-slate-600">{{ $update->content }}</p>
                            </div>
                        @empty
                            <div class="text-center py-12 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                                <p class="text-slate-500 italic">Belum ada kabar terbaru dari mitra.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: Sidebar Donasi (Sticky) --}}
            <div class="lg:col-span-1">
                <div class="sticky top-24 space-y-8">

                    {{-- Kartu Donasi --}}
                    <div
                        class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden p-6 sm:p-8">
                        <div class="mb-6">
                            <div class="flex justify-between items-end mb-2">
                                <span
                                    class="text-3xl font-bold text-slate-900 font-serif">{{ number_format($totalTrees) }}</span>
                                <span class="text-sm font-medium text-slate-500 mb-1">dari target
                                    {{ number_format($project->target_trees) }} Pohon</span>
                            </div>

                            {{-- Progress Bar --}}
                            <div class="w-full bg-slate-100 rounded-full h-3 mb-4 overflow-hidden">
                                <div class="bg-emerald-500 h-3 rounded-full relative"
                                    style="width: {{ $progressPercentage }}%">
                                    <div class="absolute inset-0 bg-white/20 animate-[shimmer_2s_infinite]"></div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-xs text-slate-500 font-medium">
                                <span>{{ number_format($progressPercentage, 0) }}% Tercapai</span>
                                <span>{{ $co2AbsorptionPerYear }} kg CO₂/thn terserap</span>
                            </div>
                        </div>

                        <form action="{{ route('donations.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="project_id" value="{{ $project->id }}">

                            <label class="block text-sm font-bold text-slate-700 mb-2">Nominal Donasi</label>
                            <div class="relative mb-4">
                                <span class="absolute left-4 top-3.5 text-slate-400 font-semibold">Rp</span>
                                <input type="number" name="amount" required min="10000" placeholder="0"
                                    class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 font-bold focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 focus:bg-white transition-all outline-none"
                                    oninput="document.getElementById('tree-count').innerText = Math.floor(this.value / {{ $project->cost_per_tree }})">
                            </div>

                            <div
                                class="bg-emerald-50 border border-emerald-100 rounded-lg p-3 flex items-center gap-3 mb-6">
                                <div
                                    class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 font-bold text-sm">
                                    🌲
                                </div>
                                <div class="text-sm text-emerald-800">
                                    <span class="font-bold" id="tree-count">0</span> Pohon akan ditanam
                                    <span class="block text-xs text-emerald-600 opacity-80">(@ Rp
                                        {{ number_format($project->cost_per_tree) }}/pohon)</span>
                                </div>
                            </div>

                            <div class="space-y-3 mb-6">
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1 uppercase tracking-wide">Nama
                                        Anda</label>
                                    <input type="text" name="name" required
                                        class="w-full px-4 py-2 text-sm border border-slate-200 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 outline-none">
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1 uppercase tracking-wide">Email</label>
                                    <input type="email" name="email" required
                                        class="w-full px-4 py-2 text-sm border border-slate-200 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 outline-none">
                                </div>
                            </div>

                            <button type="submit"
                                class="w-full bg-emerald-600 text-white font-bold py-4 rounded-xl shadow-lg shadow-emerald-200 hover:bg-emerald-500 hover:shadow-emerald-300 hover:-translate-y-1 transition-all duration-300">
                                Donasi Sekarang
                            </button>
                            <p class="text-xs text-center text-slate-400 mt-3">Pembayaran aman & transparan.</p>
                        </form>
                    </div>

                    {{-- Top Donors --}}
                    @if (count($topDonors ?? []) > 0)
                        <div class="bg-white rounded-2xl border border-slate-100 p-6">
                            <h3 class="font-bold text-slate-900 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                Pahlawan Lingkungan
                            </h3>
                            <div class="space-y-4">
                                @foreach ($topDonors as $donor)
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 font-bold text-sm">
                                            {{ substr($donor->donor_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="text-sm font-semibold text-slate-900">{{ $donor->donor_name }}
                                            </div>
                                            <div class="text-xs text-emerald-600 font-medium">Rp
                                                {{ number_format($donor->total_donation) }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
@endsection
