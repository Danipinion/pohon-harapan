@extends('layouts.app')

@section('content')
    <div class="bg-gray-50 py-12">
        <div class="container mx-auto px-6">
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-2">
                    {{-- Image Side --}}
                    <div class="relative h-96 lg:h-auto">
                        <img src="{{ $project->image_url ?? 'https://placehold.co/800x600' }}" alt="{{ $project->title }}"
                            class="absolute inset-0 w-full h-full object-cover">
                        <div class="absolute inset-0 bg-linear-to-t from-black/60 to-transparent lg:hidden"></div>
                    </div>

                    {{-- Content Side --}}
                    <div class="p-8 lg:p-12 flex flex-col justify-center">
                        <div class="flex items-center gap-2 mb-4">
                            <span
                                class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-green-100 text-green-800">
                                {{ $project->status }}
                            </span>
                            <span class="text-gray-500 text-sm flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                {{ $project->location }}
                            </span>
                        </div>

                        <h1 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-6">{{ $project->title }}</h1>

                        {{-- Progress Bar --}}
                        <div class="mb-8">
                            <div class="flex justify-between text-sm font-medium mb-2">
                                <span class="text-gray-700">Terkumpul: <span
                                        class="text-green-600 font-bold">{{ number_format($totalTrees) }}</span>
                                    pohon</span>
                                <span class="text-gray-500">Target: {{ number_format($project->target_trees) }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-green-500 h-3 rounded-full transition-all duration-1000"
                                    style="width: {{ min($progressPercentage, 100) }}%"></div>
                            </div>
                        </div>

                        {{-- Donation Form --}}
                        <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                            <h3 class="font-bold text-gray-900 mb-4">Dukung Proyek Ini</h3>
                            <form action="{{ route('donations.store') }}" method="POST" class="space-y-4">
                                @csrf
                                <input type="hidden" name="project_id" value="{{ $project->id }}">

                                <div class="grid grid-cols-2 gap-4">
                                    <input type="text" name="name" placeholder="Nama Anda" required
                                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                    <input type="email" name="email" placeholder="Email" required
                                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                </div>

                                <div class="relative">
                                    <span class="absolute left-4 top-3.5 text-gray-500">Rp</span>
                                    <input type="number" name="amount" placeholder="Jumlah Donasi (Min 10.000)"
                                        min="10000" required
                                        class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-green-500 focus:border-transparent font-semibold text-gray-700">
                                </div>

                                <button type="submit"
                                    class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-xl transition-all shadow-lg hover:shadow-green-500/30">
                                    Lanjutkan Pembayaran
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Description Section with Typography Plugin --}}
                <div class="px-8 lg:px-12 py-12 border-t border-gray-100">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Tentang Proyek</h2>
                    <div class="prose prose-lg prose-green max-w-none text-gray-600">
                        {!! $project->short_description !!}
                    </div>
                </div>

                {{-- Donors List --}}
                @if (count($topDonors) > 0)
                    <div class="px-8 lg:px-12 py-12 bg-gray-50 border-t border-gray-100">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Pahlawan Lingkungan</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach ($topDonors as $donor)
                                <div class="bg-white p-4 rounded-xl shadow-sm flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center font-bold">
                                            {{ substr($donor->donor_name, 0, 1) }}
                                        </div>
                                        <span class="font-medium text-gray-900">{{ $donor->donor_name }}</span>
                                    </div>
                                    <span class="text-sm font-semibold text-green-600">Rp
                                        {{ number_format($donor->total_donation) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
