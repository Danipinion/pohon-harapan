@extends('layouts.admin')
@section('title', 'Buat Proyek Baru')

{{-- Resource Trix Editor --}}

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
            min-height: 250px;
            background-color: white;
        }

        trix-editor:focus {
            border-color: #10b981 !important;
            box-shadow: 0 0 0 1px #10b981 !important;
            outline: none;
        }

        .trix-button-group {
            background-color: #f8fafc;
            border-radius: 0.5rem;
            margin-bottom: 10px;
        }
    </style>
</head>

@section('content')
    <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data"
        class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
        @csrf

        {{-- KOLOM KIRI: Upload Gambar --}}
        <div class="lg:col-span-1">
            {{-- Tambahkan lg:sticky top-24 agar sticky hanya di desktop --}}
            <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200 lg:sticky lg:top-24">
                <label class="block text-sm font-semibold text-slate-700 mb-4">Foto Utama</label>

                <div x-data="imageViewer()" class="relative group cursor-pointer" @click="$refs.fileInput.click()">
                    <div
                        class="aspect-video w-full rounded-lg border-2 border-dashed border-slate-300 bg-slate-50 flex flex-col items-center justify-center overflow-hidden hover:bg-emerald-50 hover:border-emerald-400 transition-colors">
                        <template x-if="!imageUrl">
                            <div class="text-center p-4">
                                <svg class="w-8 h-8 text-slate-400 mx-auto mb-2" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-xs text-slate-500 font-medium">Klik untuk upload</span>
                            </div>
                        </template>
                        <template x-if="imageUrl">
                            <img :src="imageUrl" class="w-full h-full object-cover">
                        </template>

                        {{-- Overlay Ganti Foto --}}
                        <div x-show="imageUrl"
                            class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                            <span
                                class="text-white text-xs font-bold border border-white px-3 py-1 rounded-full backdrop-blur-sm">Ganti
                                Foto</span>
                        </div>
                    </div>
                    <input type="file" name="image" x-ref="fileInput" @change="fileChosen" class="hidden"
                        accept="image/*">
                </div>
                <p class="text-[10px] text-slate-400 mt-2 text-center sm:text-left">Format: JPG, PNG. Maks 2MB. Otomatis
                    dioptimasi.</p>
            </div>
        </div>

        {{-- KOLOM KANAN: Form Data --}}
        <div class="lg:col-span-2">
            <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200 space-y-6">

                {{-- Judul --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Judul Proyek</label>
                    <input type="text" name="title" required placeholder="Contoh: Penanaman Mangrove di Pesisir Jawa"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all text-sm sm:text-base">
                </div>

                {{-- Grid: Target & Biaya --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Target Pohon</label>
                        <div class="relative">
                            <input type="number" name="target_trees" required
                                class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none transition-all text-sm sm:text-base">
                            <span
                                class="absolute right-3 top-2 text-xs text-slate-400 font-bold bg-white pl-2 h-6 flex items-center">Pohon</span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Biaya / Pohon</label>
                        <div class="relative">
                            <span
                                class="absolute left-3 top-2 text-xs text-slate-500 font-bold h-6 flex items-center">Rp</span>
                            <input type="number" name="cost_per_tree" required
                                class="w-full pl-8 pr-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none transition-all text-sm sm:text-base">
                        </div>
                    </div>
                </div>

                {{-- Grid: Lokasi & Mitra --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Lokasi</label>
                        <input type="text" name="location" required
                            class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none transition-all text-sm sm:text-base">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Mitra Penanam</label>
                        <input type="text" name="partner_name" required
                            class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none transition-all text-sm sm:text-base">
                    </div>
                </div>

                {{-- Status Proyek (Radio Button Responsive) --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Status Proyek</label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="status" value="pending" class="peer sr-only" checked>
                            <div
                                class="rounded-lg border border-slate-200 p-3 text-center transition-all hover:bg-slate-50 peer-checked:border-amber-500 peer-checked:bg-amber-50 peer-checked:text-amber-700">
                                <div class="text-sm font-semibold">Pending</div>
                                <div class="text-[10px] opacity-70">Persiapan</div>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="status" value="active" class="peer sr-only">
                            <div
                                class="rounded-lg border border-slate-200 p-3 text-center transition-all hover:bg-slate-50 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700">
                                <div class="text-sm font-semibold">Active</div>
                                <div class="text-[10px] opacity-70">Sedang Jalan</div>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Deskripsi Singkat --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Singkat</label>
                    <textarea name="short_description" rows="2" required placeholder="Ringkasan 1-2 kalimat untuk kartu proyek..."
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none transition-all text-sm sm:text-base"></textarea>
                </div>

                {{-- Rich Text Editor (Body) --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Cerita Lengkap (Body)</label>
                    <input id="body_content" type="hidden" name="body">
                    <trix-editor input="body_content"
                        placeholder="Tuliskan cerita detail, tujuan, dan dampak proyek di sini..."
                        class="prose prose-sm max-w-none"></trix-editor>
                </div>

                {{-- Tombol Aksi (Responsive) --}}
                <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-6 border-t border-slate-100 mt-6">
                    <a href="{{ route('admin.projects.index') }}"
                        class="w-full sm:w-auto px-5 py-2.5 text-center text-slate-600 border border-slate-300 hover:bg-slate-50 rounded-lg font-medium transition">Batal</a>
                    <button type="submit"
                        class="w-full sm:w-auto px-5 py-2.5 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-700 shadow-lg shadow-emerald-200 transition transform hover:-translate-y-0.5">
                        Simpan Proyek
                    </button>
                </div>
            </div>
        </div>
    </form>

    <script>
        function imageViewer() {
            return {
                imageUrl: null,
                fileChosen(event) {
                    this.fileToDataUrl(event, src => this.imageUrl = src)
                },
                fileToDataUrl(event, callback) {
                    if (!event.target.files.length) return
                    let file = event.target.files[0],
                        reader = new FileReader()
                    reader.readAsDataURL(file)
                    reader.onload = e => callback(e.target.result)
                },
            }
        }

        document.addEventListener("trix-file-accept", function(event) {
            event.preventDefault();
        });
    </script>
@endsection
