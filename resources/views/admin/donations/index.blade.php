@extends('layouts.admin')
@section('title', 'Verifikasi Donasi')

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden" x-data="{ showProofModal: false, proofUrl: '', rejectModalOpen: false, rejectUrl: '', acceptModalOpen: false, acceptUrl: '' }">

        {{-- Header --}}
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <div>
                <h2 class="font-bold text-slate-800">Daftar Masuk Donasi</h2>
                <p class="text-xs text-slate-500 mt-1">Cek bukti transfer sebelum melakukan verifikasi.</p>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Donatur</th>
                        <th class="px-6 py-4">Proyek</th>
                        <th class="px-6 py-4">Jumlah & Pohon</th>
                        <th class="px-6 py-4">Bukti</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($donations as $donation)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-900">{{ $donation->donor_name }}</div>
                                <div class="text-xs text-slate-400">{{ $donation->donor_email }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="truncate max-w-[150px]" title="{{ $donation->project->title ?? '-' }}">
                                    {{ $donation->project->title ?? '-' }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-emerald-600">Rp {{ number_format($donation->amount) }}</div>
                                <div class="text-xs text-slate-500">{{ $donation->tree_quantity }} Pohon</div>
                            </td>
                            <td class="px-6 py-4">
                                @if ($donation->payment_proof)
                                    <button
                                        @click="showProofModal = true; proofUrl = '{{ Str::startsWith($donation->payment_proof, 'http') ? $donation->payment_proof : asset('storage/' . $donation->payment_proof) }}'"
                                        class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-600 px-2 py-1 rounded border border-slate-300 flex items-center gap-1 transition-colors">
                                        <i data-lucide="image" class="w-3 h-3"></i> Lihat
                                    </button>
                                @else
                                    <span class="text-xs text-slate-400 italic">Tanpa Bukti</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if ($donation->status == 'paid')
                                    <span
                                        class="px-2 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-bold border border-emerald-200">Diterima</span>
                                @elseif($donation->status == 'rejected')
                                    <span
                                        class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-bold border border-red-200">Ditolak</span>
                                @else
                                    <span
                                        class="px-2 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-bold border border-amber-200">Pending</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if ($donation->status == 'pending')
                                    <div class="flex justify-end gap-2">
                                        {{-- Tombol Terima --}}
                                        <button
                                            @click="acceptModalOpen = true; acceptUrl = '{{ route('admin.donations.status', $donation->id) }}'"
                                            class="p-2 bg-emerald-100 text-emerald-700 hover:bg-emerald-600 hover:text-white rounded-lg transition-all"
                                            title="Terima">
                                            <i data-lucide="check" class="w-4 h-4"></i>
                                        </button>

                                        {{-- Tombol Tolak (Buka Modal) --}}
                                        <button
                                            @click="rejectModalOpen = true; rejectUrl = '{{ route('admin.donations.status', $donation->id) }}'"
                                            class="p-2 bg-red-100 text-red-700 hover:bg-red-600 hover:text-white rounded-lg transition-all"
                                            title="Tolak">
                                            <i data-lucide="x" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                @else
                                    <span class="text-slate-300 text-xs flex justify-end items-center gap-1">
                                        <i data-lucide="lock" class="w-3 h-3"></i> Selesai
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">Belum ada data donasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="p-4 border-t border-slate-100">
            {{ $donations->links() }}
        </div>

        {{-- MODAL 1: LIHAT BUKTI TRANSFER --}}
        <div x-show="showProofModal" class="relative z-50" style="display: none;">
            <div class="fixed inset-0 bg-black/80 backdrop-blur-sm" @click="showProofModal = false"></div>
            <div class="fixed inset-0 flex items-center justify-center p-4">
                <div class="bg-white p-2 rounded-xl max-w-2xl w-full max-h-[90vh] overflow-hidden relative shadow-2xl">
                    <button @click="showProofModal = false"
                        class="absolute top-4 right-4 bg-black/50 text-white p-2 rounded-full hover:bg-black/70 transition">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                    <img :src="proofUrl" alt="Bukti Transfer" class="w-full h-full object-contain rounded-lg">
                </div>
            </div>
        </div>

        {{-- MODAL 2: TOLAK DONASI (ALASAN) --}}
        <div x-show="rejectModalOpen" class="relative z-50" style="display: none;">
            <div class="fixed inset-0 bg-slate-900/50" @click="rejectModalOpen = false"></div>
            <div class="fixed inset-0 flex items-center justify-center p-4">
                <div class="bg-white rounded-xl shadow-xl max-w-md w-full overflow-hidden transform transition-all">
                    <form :action="rejectUrl" method="POST">
                        @csrf @method('PUT')
                        <input type="hidden" name="status" value="rejected">

                        <div class="p-6">
                            <h3 class="text-lg font-bold text-slate-900 mb-2">Tolak Donasi</h3>
                            <p class="text-sm text-slate-500 mb-4">Silakan berikan alasan mengapa donasi ini ditolak. Alasan
                                akan muncul di dashboard donatur.</p>

                            <label class="block text-sm font-semibold text-slate-700 mb-1">Alasan Penolakan</label>
                            <textarea name="admin_notes" required rows="3"
                                placeholder="Contoh: Bukti transfer buram / Nominal tidak sesuai..."
                                class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 outline-none text-sm"></textarea>
                        </div>

                        <div class="px-6 py-4 bg-slate-50 flex justify-end gap-3 border-t border-slate-100">
                            <button type="button" @click="rejectModalOpen = false"
                                class="px-4 py-2 text-slate-600 font-medium hover:bg-slate-200 rounded-lg transition">Batal</button>
                            <button type="submit"
                                class="px-4 py-2 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 shadow-lg shadow-red-200 transition">Konfirmasi
                                Tolak</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- MODAL 3: TERIMA DONASI --}}
        <div x-show="acceptModalOpen" class="relative z-50" style="display: none;">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm" @click="acceptModalOpen = false"></div>
            <div class="fixed inset-0 flex items-center justify-center p-4">
                <div
                    class="bg-white rounded-xl shadow-xl max-w-sm w-full overflow-hidden transform transition-all scale-100">
                    <div class="p-6 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 mb-4">
                            <i data-lucide="check" class="w-6 h-6 text-emerald-600"></i>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">Terima Donasi?</h3>
                        <p class="text-sm text-slate-500 mt-2">
                            Pastikan dana sudah masuk ke rekening. Aksi ini akan memperbarui status donasi menjadi
                            "Diterima".
                        </p>
                    </div>

                    <div class="px-6 py-4 bg-slate-50 flex justify-center gap-3 border-t border-slate-100">
                        <button @click="acceptModalOpen = false"
                            class="px-4 py-2 text-slate-600 font-medium hover:bg-slate-200 rounded-lg transition">Batal</button>

                        <form :action="acceptUrl" method="POST">
                            @csrf @method('PUT')
                            <input type="hidden" name="status" value="paid">
                            <button type="submit"
                                class="px-4 py-2 bg-emerald-600 text-white font-medium rounded-lg hover:bg-emerald-700 shadow-lg shadow-emerald-200 transition">
                                Ya, Verifikasi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
