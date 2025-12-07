@extends('layouts.admin')
@section('title', 'Edit & Update Proyek')

{{-- Trix Editor Resource --}}

<head>
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
    <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
    <style>
        trix-toolbar .trix-button--active {
            background: #d1fae5 !important;
            color: #047857 !important;
        }

        trix-editor {
            border-color: #cbd5e1 !important;
            border-radius: 0.5rem;
            background-color: white;
        }

        trix-editor:focus {
            border-color: #10b981 !important;
            box-shadow: 0 0 0 1px #10b981 !important;
            outline: none;
        }

        .trix-content {
            font-size: 0.875rem;
        }

        /* Text sm */
    </style>
</head>

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

        {{-- KOLOM KIRI: Form Edit Data Proyek --}}
        <div class="xl:col-span-2 space-y-6">
            <form action="{{ route('admin.projects.update', $project->id) }}" method="POST"
                class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                @csrf
                @method('PUT')

                <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2">
                        <i data-lucide="edit" class="w-5 h-5 text-emerald-600"></i>
                        Informasi Kampanye
                    </h3>
                    <span class="text-xs text-slate-400">Gambar tidak dapat diubah</span>
                </div>

                <div class="space-y-5">
                    {{-- Judul --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Judul Proyek</label>
                        <input type="text" name="title" value="{{ $project->title }}" required
                            class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none transition-all">
                    </div>

                    {{-- Grid: Target & Biaya --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Target Pohon</label>
                            <div class="relative">
                                <input type="number" name="target_trees" value="{{ $project->target_trees }}" required
                                    class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                                <span
                                    class="absolute right-3 top-2 text-xs text-slate-400 font-bold bg-white pl-2">Pohon</span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Biaya / Pohon</label>
                            <div class="relative">
                                <span class="absolute left-3 top-2 text-xs text-slate-500 font-bold">Rp</span>
                                <input type="number" name="cost_per_tree" value="{{ $project->cost_per_tree }}" required
                                    class="w-full pl-8 pr-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>
                        </div>
                    </div>

                    {{-- Grid: Lokasi & Mitra --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Lokasi</label>
                            <input type="text" name="location" value="{{ $project->location }}" required
                                class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Mitra Penanam</label>
                            <input type="text" name="partner_name" value="{{ $project->partner_name }}" required
                                class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                        </div>
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Status Proyek</label>
                        <div class="grid grid-cols-3 gap-3">
                            @foreach (['pending' => 'Persiapan', 'active' => 'Sedang Jalan', 'completed' => 'Selesai'] as $val => $label)
                                <label class="cursor-pointer">
                                    <input type="radio" name="status" value="{{ $val }}" class="peer sr-only"
                                        {{ $project->status == $val ? 'checked' : '' }}>
                                    <div
                                        class="rounded-lg border border-slate-200 p-2 text-center transition-all hover:bg-slate-50
                                peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700">
                                        <div class="text-sm font-semibold">{{ ucfirst($val) }}</div>
                                        <div class="text-[10px] opacity-70">{{ $label }}</div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Deskripsi Singkat --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Singkat</label>
                        <textarea name="short_description" rows="2" required
                            class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">{{ $project->short_description }}</textarea>
                    </div>

                    {{-- Body (Trix) --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Cerita Lengkap</label>
                        <input id="body_content" type="hidden" name="body" value="{{ $project->body }}">
                        <trix-editor input="body_content" class="min-h-[200px]"></trix-editor>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-slate-100 flex justify-end gap-3">
                    <a href="{{ route('admin.projects.index') }}"
                        class="px-5 py-2.5 text-slate-600 hover:bg-slate-50 rounded-lg font-medium transition">Kembali</a>
                    <button type="submit"
                        class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 shadow-lg shadow-blue-200 transition">Update
                        Data</button>
                </div>
            </form>
        </div>

        {{-- KOLOM KANAN: Update Progress / Kabar Terbaru --}}
        <div class="xl:col-span-1 space-y-6">

            {{-- Form Tambah Kabar --}}
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 sticky top-6">
                <div class="mb-6 pb-4 border-b border-slate-100">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2">
                        <i data-lucide="megaphone" class="w-5 h-5 text-amber-500"></i>
                        Posting Kabar Terbaru
                    </h3>
                    <p class="text-xs text-slate-500 mt-1">Bagikan perkembangan proyek kepada donatur.</p>
                </div>

                <form action="{{ route('admin.projects.add-update', $project->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-1">Judul
                            Kabar</label>
                        <input type="text" name="title" required placeholder="Misal: Penanaman Tahap 1 Selesai"
                            class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-1">Isi Kabar</label>
                        <input id="update_content" type="hidden" name="body">
                        <trix-editor input="update_content" class="min-h-[150px] bg-slate-50"
                            placeholder="Ceritakan apa yang terjadi..."></trix-editor>
                    </div>

                    <button type="submit"
                        class="w-full py-2.5 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-700 shadow-md transition flex justify-center items-center gap-2">
                        <i data-lucide="send" class="w-4 h-4"></i> Publikasikan
                    </button>
                </form>

                {{-- Riwayat Update --}}
                <div class="mt-8 pt-6 border-t border-slate-100">
                    <h4 class="font-semibold text-slate-800 text-sm mb-4">Riwayat Kabar</h4>

                    <div class="space-y-4 max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                        @forelse($updates as $update)
                            <div class="relative pl-4 border-l-2 border-slate-200 pb-1">
                                <div
                                    class="absolute -left-[5px] top-1.5 w-2.5 h-2.5 bg-emerald-500 rounded-full ring-2 ring-white">
                                </div>
                                <p class="text-xs text-slate-400 mb-0.5">
                                    {{ \Carbon\Carbon::parse($update->created_at)->format('d M Y, H:i') }}</p>
                                <h5 class="font-bold text-slate-700 text-sm">{{ $update->title }}</h5>
                                <div class="text-xs text-slate-600 mt-1 line-clamp-2">
                                    {!! strip_tags($update->content) !!}
                                </div>
                            </div>
                        @empty
                            <div
                                class="text-center py-6 text-slate-400 text-xs italic bg-slate-50 rounded-lg border border-dashed border-slate-200">
                                Belum ada kabar yang diposting.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Matikan upload file attachment di Trix
        document.addEventListener("trix-file-accept", function(event) {
            event.preventDefault();
        });
    </script>
@endsection
