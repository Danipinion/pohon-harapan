@extends('layouts.admin')

@section('title', 'Kelola Proyek')

@section('content')
    {{-- Wrap seluruh konten dengan x-data untuk mengelola state Modal --}}
    <div x-data="{ deleteModalOpen: false, deleteAction: '' }">

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

            {{-- Header Tools (Search & Create) --}}
            <div
                class="p-4 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-stretch sm:items-center gap-4">

                {{-- Form Pencarian (Method GET) --}}
                <form action="{{ route('admin.projects.index') }}" method="GET" class="relative w-full sm:w-72">
                    <span class="absolute left-3 top-2.5 text-slate-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari proyek..."
                        class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all">

                    {{-- Tombol reset search (muncul jika sedang mencari) --}}
                    @if (request('search'))
                        <a href="{{ route('admin.projects.index') }}"
                            class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </a>
                    @endif
                </form>

                <a href="{{ route('admin.projects.create') }}"
                    class="inline-flex justify-center items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm shadow-emerald-200 w-full sm:w-auto">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                    Buat Proyek Baru
                </a>
            </div>

            {{-- Table Container --}}
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left text-sm text-slate-600 whitespace-nowrap">
                    <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500">
                        <tr>
                            <th class="px-4 sm:px-6 py-4">Proyek</th>
                            <th class="px-4 sm:px-6 py-4">Target & Biaya</th>
                            <th class="px-4 sm:px-6 py-4">Status</th>
                            <th class="px-4 sm:px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($projects as $project)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-4 sm:px-6 py-4">
                                    <div class="flex items-center gap-3 sm:gap-4">
                                        <img src="{{ $project->image_url ?? 'https://placehold.co/100' }}" alt=""
                                            class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg object-cover bg-slate-100 border border-slate-200 shrink-0">
                                        <div class="min-w-0 max-w-[150px] sm:max-w-xs">
                                            <div class="font-bold text-slate-900 truncate" title="{{ $project->title }}">
                                                {{ $project->title }}</div>
                                            <div class="text-xs text-slate-400 flex items-center gap-1 mt-0.5 truncate">
                                                <i data-lucide="map-pin" class="w-3 h-3 shrink-0"></i>
                                                {{ $project->location }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 sm:px-6 py-4">
                                    <div class="font-medium text-slate-900">{{ number_format($project->target_trees) }}
                                        Pohon</div>
                                    <div class="text-xs text-slate-500">@ Rp {{ number_format($project->cost_per_tree) }}
                                    </div>
                                </td>
                                <td class="px-4 sm:px-6 py-4">
                                    @php
                                        $statusColors = [
                                            'active' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                            'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
                                            'completed' => 'bg-blue-100 text-blue-700 border-blue-200',
                                        ];
                                        $color = $statusColors[$project->status] ?? 'bg-slate-100 text-slate-700';
                                    @endphp
                                    <span
                                        class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $color }}">
                                        {{ ucfirst($project->status) }}
                                    </span>
                                </td>
                                <td class="px-4 sm:px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.projects.edit', $project->id) }}"
                                            class="p-2 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-all"
                                            title="Edit">
                                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                                        </a>

                                        {{-- Tombol Hapus (Pemicu Modal) --}}
                                        <button type="button"
                                            @click="deleteModalOpen = true; deleteAction = '{{ route('admin.projects.destroy', $project->id) }}'"
                                            class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all"
                                            title="Hapus">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                                    <div class="flex flex-col items-center">
                                        <i data-lucide="folder-open" class="w-10 h-10 mb-3 opacity-50"></i>
                                        <p>Belum ada data proyek.</p>
                                        @if (request('search'))
                                            <p class="text-xs mt-1">Coba kata kunci lain.</p>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination Links --}}
            <div class="p-4 border-t border-slate-100 bg-slate-50">
                {{ $projects->links() }}
            </div>
        </div>

        {{-- MODAL HAPUS (Alpine.js) --}}
        <div x-show="deleteModalOpen" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            {{-- Backdrop --}}
            <div x-show="deleteModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-slate-900/75 transition-opacity"></div>

            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">

                    {{-- Modal Panel --}}
                    <div x-show="deleteModalOpen" @click.away="deleteModalOpen = false"
                        x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave="ease-in duration-200"
                        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">

                        <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div
                                    class="mx-auto flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                    <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                        stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                    </svg>
                                </div>
                                <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                    <h3 class="text-base font-semibold leading-6 text-slate-900" id="modal-title">Hapus
                                        Proyek?</h3>
                                    <div class="mt-2">
                                        <p class="text-sm text-slate-500">Apakah Anda yakin ingin menghapus proyek ini?
                                            Data yang dihapus tidak dapat dikembalikan lagi.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-slate-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                            <form :action="deleteAction" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">Ya,
                                    Hapus</button>
                            </form>
                            <button type="button" @click="deleteModalOpen = false"
                                class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto">Batal</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
