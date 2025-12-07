@php
    // Hitung persentase progress (Logic sederhana di view untuk tampilan)
    $percentage =
        ($project->total_trees ?? 0) > 0 && $project->target_trees > 0
            ? min(($project->total_trees / $project->target_trees) * 100, 100)
            : 0;
@endphp

<div
    class="flex flex-col bg-white rounded-xl overflow-hidden border border-slate-200 hover:border-emerald-200 hover:shadow-lg hover:shadow-emerald-500/5 transition-all duration-300 group h-full">
    {{-- Image Wrapper --}}
    <div class="relative h-52 overflow-hidden bg-slate-100">
        <img src="{{ $project->image_url ?? 'https://placehold.co/600x400/e2e8f0/475569?text=Project+Image' }}"
            alt="{{ $project->title }}"
            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

        {{-- Status Badge --}}
        <div class="absolute top-3 left-3">
            @if ($project->status == 'active')
                <span
                    class="px-3 py-1 bg-emerald-500/90 backdrop-blur text-white text-xs font-semibold rounded-full uppercase tracking-wide">
                    Sedang Berjalan
                </span>
            @elseif($project->status == 'completed')
                <span
                    class="px-3 py-1 bg-blue-500/90 backdrop-blur text-white text-xs font-semibold rounded-full uppercase tracking-wide">
                    Selesai
                </span>
            @else
                <span
                    class="px-3 py-1 bg-slate-500/90 backdrop-blur text-white text-xs font-semibold rounded-full uppercase tracking-wide">
                    Persiapan
                </span>
            @endif
        </div>
    </div>

    {{-- Content --}}
    <div class="p-6 flex flex-col grow">
        <div class="flex items-center text-xs text-slate-500 mb-3 gap-1.5 font-medium uppercase tracking-wider">
            <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            {{ $project->location }}
        </div>

        <h3
            class="text-xl font-bold text-slate-900 mb-3 leading-snug group-hover:text-emerald-700 transition-colors font-serif">
            <a href="{{ route('projects.show', $project->slug) }}">
                {{ $project->title }}
            </a>
        </h3>

        <p class="text-slate-600 text-sm line-clamp-2 mb-6 leading-relaxed">
            {{ $project->short_description }}
        </p>

        <div class="mt-auto">
            {{-- Progress Bar --}}
            <div class="flex justify-between text-xs font-semibold mb-2">
                <span class="text-emerald-700">{{ $project->total_trees ?? 0 }} tertanam</span>
                <span class="text-slate-500">Target: {{ number_format($project->target_trees) }}</span>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-2 mb-6 overflow-hidden">
                <div class="bg-emerald-500 h-2 rounded-full transition-all duration-1000"
                    style="width: {{ $percentage }}%"></div>
            </div>

            <a href="{{ route('projects.show', $project->slug) }}"
                class="block w-full text-center bg-white border border-slate-200 text-slate-700 hover:bg-emerald-600 hover:text-white hover:border-emerald-600 font-semibold py-2.5 rounded-lg transition-all duration-200 text-sm">
                Lihat Detail & Donasi
            </a>
        </div>
    </div>
</div>
