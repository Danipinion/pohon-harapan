@extends('layouts.app')
@section('content')
    <div class="container mx-auto px-6 py-12">
        <h1 class="text-2xl font-bold text-slate-800 mb-6 font-serif">Riwayat Donasi Saya</h1>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500">
                        <tr>
                            <th class="px-6 py-4">Proyek</th>
                            <th class="px-6 py-4">Jumlah</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($donations as $d)
                            <tr>
                                <td class="px-6 py-4 font-medium text-slate-900">{{ $d->project->title }}</td>
                                <td class="px-6 py-4">
                                    Rp {{ number_format($d->amount) }}
                                    <span class="text-xs text-slate-400 block">{{ $d->tree_quantity }} Pohon</span>
                                </td>
                                <td class="px-6 py-4">{{ \Carbon\Carbon::parse($d->created_at)->format('d M Y') }}</td>
                                <td class="px-6 py-4">
                                    @if ($d->status == 'paid')
                                        <span
                                            class="px-2 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-bold">Diterima</span>
                                    @elseif($d->status == 'rejected')
                                        <span
                                            class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-bold">Ditolak</span>
                                    @else
                                        <span
                                            class="px-2 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-bold">Menunggu</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if ($d->status == 'rejected' && $d->admin_notes)
                                        <div
                                            class="text-red-600 text-xs bg-red-50 p-2 rounded border border-red-100 max-w-xs">
                                            <strong>Alasan:</strong> {{ $d->admin_notes }}
                                        </div>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-400">Belum ada riwayat donasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
