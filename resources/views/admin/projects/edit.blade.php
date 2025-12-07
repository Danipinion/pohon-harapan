@extends('layouts.admin')

@section('title', 'Edit Proyek & Update')

@section('content')

    <div class="bg-white shadow rounded-lg p-6 mb-8">
        <h2 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Edit Informasi Proyek</h2>
        <form action="{{ route('admin.projects.update', $project->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Judul Proyek</label>
                        <input type="text" name="title" value="{{ $project->title }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Lokasi</label>
                        <input type="text" name="location" value="{{ $project->location }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Mitra</label>
                        <input type="text" name="partner_name" value="{{ $project->partner_name }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2">
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Target Pohon</label>
                            <input type="number" name="target_trees" value="{{ $project->target_trees }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Biaya per Pohon</label>
                            <input type="number" name="cost_per_tree" value="{{ $project->cost_per_tree }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2">
                            <option value="pending" {{ $project->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="active" {{ $project->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="completed" {{ $project->status == 'completed' ? 'selected' : '' }}>Completed
                            </option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Perbarui Data
                    Proyek</button>
            </div>
        </form>
    </div>

    <div class="bg-gray-50 border border-gray-200 shadow rounded-lg p-6">
        <h2 class="text-lg font-medium text-gray-900 mb-2">📢 Tambah Kabar Terbaru (Update Progress)</h2>
        <p class="text-sm text-gray-500 mb-4">Bagikan perkembangan penanaman pohon kepada para donatur. Kabar ini akan
            muncul di halaman detail proyek.</p>

        <form action="{{ route('admin.projects.add-update', $project->id) }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Judul Kabar (Contoh: Penanaman Tahap 1
                        Selesai)</label>
                    <input type="text" name="title" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 border p-2">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Isi Kabar</label>
                    <textarea name="content" rows="4" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 border p-2"
                        placeholder="Ceritakan apa yang telah dicapai..."></textarea>
                </div>
            </div>

            <div class="mt-4 flex justify-end">
                <button type="submit"
                    class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Posting Kabar
                </button>
            </div>
        </form>
    </div>

@endsection
