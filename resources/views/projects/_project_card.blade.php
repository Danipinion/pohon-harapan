<div
    class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col h-full">
    <div class="relative h-56 overflow-hidden">
        {{-- Backend should serve image URL --}}
        <img src="{{ $project->image_url ?? 'https://placehold.co/600x400' }}" alt="{{ $project->title }}"
            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        <div
            class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold text-gray-800 uppercase tracking-wider shadow-sm">
            {{ $project->status }}
        </div>
    </div>
    <div class="p-6 flex flex-col grow">
        <div class="flex items-center text-xs text-gray-500 mb-3 gap-2">
            <svg class="w-4 h-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            {{ $project->location }}
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2 leading-snug group-hover:text-green-600 transition-colors">
            <a href="{{ route('projects.show', $project->slug) }}">
                {{ $project->title }}
            </a>
        </h3>
        <p class="text-gray-600 text-sm line-clamp-3 mb-6 grow">
            {{ $project->short_description }}
        </p>
        <a href="{{ route('projects.show', $project->slug) }}"
            class="block w-full text-center bg-gray-50 hover:bg-green-50 text-gray-900 hover:text-green-700 font-semibold py-3 rounded-xl transition-colors border border-gray-200 hover:border-green-200">
            Detail Proyek
        </a>
    </div>
</div>
