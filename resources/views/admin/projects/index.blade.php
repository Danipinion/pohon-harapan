@extends('layouts.admin')
@section('title', 'Kelola Proyek')

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-slate-200">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h2 class="font-bold text-slate-800">Daftar Kampanye</h2>
            <a href="{{ route('admin.projects.create') }}"
                class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition flex items-center gap-2 text-sm font-medium">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Buat Proyek
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Proyek</th>
                        <th class="px-6 py-4">Target</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($projects as $project)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <img src="{{ $project->image_url ?? 'https://placehold.co/100' }}"
                                        class="w-12 h-12 rounded-lg object-cover bg-slate-200 border border-slate-200">
                                    <div>
                                        <div class="font-bold text-slate-900">{{ $project->title }}</div>
                                        <div class="text-xs text-slate-400 mt-0.5">{{ $project->location }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-900">{{ number_format($project->target_trees) }} Pohon
                                </div>
                                <div class="text-xs text-slate-500">Rp {{ number_format($project->cost_per_tree) }}/pohon
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2.5 py-1 rounded-full text-xs font-bold border
                            {{ $project->status == 'active' ? 'bg-emerald-100 text-emerald-700 border-emerald-200' : '' }}
                            {{ $project->status == 'pending' ? 'bg-amber-100 text-amber-700 border-amber-200' : '' }}
                            {{ $project->status == 'completed' ? 'bg-blue-100 text-blue-700 border-blue-200' : '' }}">
                                    {{ ucfirst($project->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.projects.edit', $project->id) }}"
                                    class="text-slate-400 hover:text-emerald-600 font-medium transition-colors mr-3">Edit</a>
                                <button
                                    class="text-slate-400 hover:text-red-600 font-medium transition-colors">Hapus</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination Links --}}
        <div class="p-4 border-t border-slate-100">
            {{ $projects->links() }}
        </div>
    </div>
@endsection
