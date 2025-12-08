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
                    <div class="absolute inset-0 bg-linear-to-t from-slate-900/60 to-transparent opacity-60"></div>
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
                <div class="mb-6" x-data="{ activeTab: 'story' }">

                    {{-- Tab Navigasi --}}
                    <div class="flex gap-8 border-b border-gray-200 mb-8">
                        <button @click="activeTab = 'story'"
                            :class="activeTab === 'story' ? 'border-green-600 text-green-700' :
                                'border-transparent text-gray-500 hover:text-gray-700'"
                            class="pb-4 text-lg font-bold border-b-2 transition-colors">
                            Cerita Proyek
                        </button>
                        <button @click="activeTab = 'updates'"
                            :class="activeTab === 'updates' ? 'border-green-600 text-green-700' :
                                'border-transparent text-gray-500 hover:text-gray-700'"
                            class="pb-4 text-lg font-bold border-b-2 transition-colors flex items-center gap-2">
                            Kabar Terbaru
                            @if (count($project->project_updates ?? []) > 0)
                                <span
                                    class="bg-green-100 text-green-700 text-xs py-0.5 px-2 rounded-full">{{ count($project->project_updates) }}</span>
                            @endif
                        </button>
                    </div>

                    {{-- Konten Tab: Cerita --}}
                    <div x-show="activeTab === 'story'" class="prose prose-lg prose-green max-w-none text-gray-600">
                        {{-- Menggunakan Str::markdown jika teks plain, atau {!! !!} jika HTML dari Trix --}}
                        {!! $project->body ?? $project->description !!}
                    </div>

                    {{-- Konten Tab: Kabar Terbaru (Timeline) --}}
                    <div x-show="activeTab === 'updates'" style="display: none;">
                        @if (isset($project->project_updates) && count($project->project_updates) > 0)
                            <div
                                class="space-y-8 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-linear-to-b before:from-transparent before:via-slate-300 before:to-transparent">

                                @foreach ($project->project_updates as $update)
                                    <div
                                        class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                                        {{-- Icon Dot --}}
                                        <div
                                            class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-slate-300 group-[.is-active]:bg-emerald-500 text-slate-500 group-[.is-active]:text-emerald-50 shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2">
                                            <svg class="fill-current" xmlns="http://www.w3.org/2000/svg" width="12"
                                                height="10">
                                                <path fill-rule="nonzero"
                                                    d="M10.422 1.257 4.655 7.025 2.553 4.923A.916.916 0 0 0 1.257 6.22l2.75 2.75a.916.916 0 0 0 1.296 0l6.415-6.416a.916.916 0 0 0-1.296-1.296Z" />
                                            </svg>
                                        </div>

                                        {{-- Card Content --}}
                                        <div
                                            class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
                                            <div class="flex items-center justify-between space-x-2 mb-1">
                                                <div class="font-bold text-slate-900">{{ $update->title }}</div>
                                                <time class="font-caveat font-medium text-emerald-500 text-sm">
                                                    {{ \Carbon\Carbon::parse($update->created_at)->format('d M Y') }}
                                                </time>
                                            </div>
                                            <div class="text-slate-500 text-sm prose prose-sm max-w-none">
                                                {!! $update->content !!}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                            </div>
                        @else
                            <div class="text-center py-12 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <h3 class="text-gray-900 font-medium">Belum Ada Kabar</h3>
                                <p class="text-gray-500 text-sm mt-1">Tim kami sedang bekerja keras di lapangan. Cek lagi
                                    nanti!</p>
                            </div>
                        @endif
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

                        @if (Session::has('user'))
                            @if ($hasPendingDonation)
                                {{-- ALERT: JIKA ADA DONASI PENDING --}}
                                <div class="bg-amber-50 border border-amber-200 rounded-xl p-6 text-center">
                                    <div
                                        class="w-12 h-12 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-3">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <h3 class="font-bold text-amber-800 mb-2">Donasi Sedang Diproses</h3>
                                    <p class="text-sm text-amber-700 mb-4">
                                        Anda memiliki donasi yang belum diverifikasi admin untuk proyek ini.
                                        Mohon tunggu hingga proses selesai sebelum melakukan donasi baru di sini.
                                    </p>
                                    <a href="{{ route('user.dashboard') }}"
                                        class="text-sm font-bold text-amber-900 underline">Cek Dashboard Saya</a>
                                </div>
                            @else
                                {{-- FORM DONASI AKTIF (Calculator) --}}
                                <div class="bg-white rounded-2xl shadow-lg border border-emerald-100 p-6"
                                    x-data="{
                                        price: {{ $project->cost_per_tree }},
                                        trees: 1,
                                        amount: {{ $project->cost_per_tree }},
                                        updateAmount() { this.amount = this.trees * this.price },
                                        updateTrees() { this.trees = Math.floor(this.amount / this.price) }
                                    }">

                                    <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                                        <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                        Mulai Donasi
                                    </h3>

                                    <form action="{{ route('donations.store') }}" method="POST"
                                        enctype="multipart/form-data" class="space-y-5">
                                        @csrf
                                        <input type="hidden" name="project_id" value="{{ $project->id }}">

                                        {{-- Input Kalkulator --}}
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Jumlah
                                                    Pohon</label>
                                                <div class="relative">
                                                    <input type="number" name="tree_quantity" x-model="trees"
                                                        @input="updateAmount()" min="1" required
                                                        class="w-full pl-3 pr-8 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none font-bold text-emerald-700">
                                                    <span
                                                        class="absolute right-3 top-2 text-xs text-slate-400 font-bold mt-0.5">Pcs</span>
                                                </div>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Total
                                                    Rupiah</label>
                                                <div class="relative">
                                                    <span
                                                        class="absolute left-3 top-2 text-xs text-slate-400 font-bold mt-0.5">Rp</span>
                                                    <input type="number" name="amount" x-model="amount"
                                                        @input="updateTrees()" min="{{ $project->cost_per_tree }}"
                                                        required
                                                        class="w-full pl-8 pr-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none font-bold text-slate-700">
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Upload Bukti --}}
                                        <div>
                                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Bukti
                                                Transfer</label>
                                            <input type="file" name="payment_proof" accept="image/*" required
                                                class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer border border-slate-200 rounded-lg">
                                            <p class="text-[10px] text-slate-400 mt-1">Format: JPG/PNG. Pastikan nominal
                                                sesuai.</p>
                                        </div>

                                        <button type="submit"
                                            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl transition-all shadow-md">
                                            Kirim Donasi
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @else
                            {{-- TAMPILKAN CTA LOGIN --}}
                            <div
                                class="text-center py-8 px-4 bg-slate-50 rounded-xl border border-dashed border-slate-300">
                                <div
                                    class="w-12 h-12 bg-slate-200 text-slate-500 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </div>
                                <h3 class="font-bold text-slate-800 mb-2">Akses Donasi Terbatas</h3>
                                <p class="text-sm text-slate-500 mb-6">Silakan masuk atau daftar terlebih dahulu untuk
                                    mulai berdonasi dan melacak jejak kebaikan Anda.</p>

                                <div class="space-y-3">
                                    <a href="{{ route('login') }}"
                                        class="block w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-3 rounded-xl transition-colors">
                                        Masuk Akun
                                    </a>
                                    <a href="{{ route('register') }}"
                                        class="block w-full bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-bold py-3 rounded-xl transition-colors">
                                        Daftar Donatur
                                    </a>
                                </div>
                            </div>
                        @endif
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
