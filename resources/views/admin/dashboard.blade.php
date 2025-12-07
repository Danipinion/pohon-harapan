@extends('layouts.admin')

@section('title', 'Overview Statistik')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 flex flex-col">
            <div class="text-slate-500 text-sm font-medium mb-1 uppercase tracking-wide">Total Donasi</div>
            <div class="text-2xl font-bold text-slate-800">Rp {{ number_format($summary->totalDonations) }}</div>
            <div class="mt-4 flex items-center text-xs font-medium text-emerald-600 bg-emerald-50 w-fit px-2 py-1 rounded">
                <i data-lucide="trending-up" class="w-3 h-3 mr-1"></i> +12% bulan ini
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 flex flex-col">
            <div class="text-slate-500 text-sm font-medium mb-1 uppercase tracking-wide">Pohon Ditanam</div>
            <div class="text-2xl font-bold text-slate-800">{{ number_format($summary->totalTrees) }} <span
                    class="text-sm font-normal text-slate-400">btg</span></div>
            <div class="mt-auto pt-4 border-t border-slate-50">
                <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                    <div class="bg-emerald-500 h-1.5 rounded-full" style="width: 70%"></div>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 flex flex-col">
            <div class="text-slate-500 text-sm font-medium mb-1 uppercase tracking-wide">Proyek Kampanye</div>
            <div class="text-2xl font-bold text-slate-800">{{ $summary->totalProjects }}</div>
            <div class="text-xs text-slate-400 mt-1">Status: Active & Completed</div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 flex flex-col">
            <div class="text-slate-500 text-sm font-medium mb-1 uppercase tracking-wide">Total Donatur</div>
            <div class="text-2xl font-bold text-slate-800">{{ number_format($summary->totalDonors) }}</div>
            <div class="mt-4 flex -space-x-2 overflow-hidden">
                <div class="w-8 h-8 rounded-full bg-slate-200 border-2 border-white"></div>
                <div class="w-8 h-8 rounded-full bg-slate-300 border-2 border-white"></div>
                <div
                    class="w-8 h-8 rounded-full bg-slate-400 border-2 border-white flex items-center justify-center text-xs text-white font-bold">
                    +</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
                <i data-lucide="bar-chart-2" class="w-5 h-5 text-emerald-500"></i>
                Tren Donasi (6 Bulan Terakhir)
            </h3>
            <div class="relative h-72 w-full">
                <canvas id="donationChart"></canvas>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i data-lucide="activity" class="w-5 h-5 text-emerald-500"></i>
                Aktivitas Terbaru
            </h3>
            <div class="space-y-4">
                @forelse($recentActivity as $activity)
                    <div class="flex items-start gap-3 pb-3 border-b border-slate-50 last:border-0 last:pb-0">
                        <div
                            class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="dollar-sign" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-800">
                                {{ $activity->donor_name }}
                                <span class="text-slate-400 font-normal">mendonasikan</span>
                                <span class="text-emerald-600 font-bold">Rp
                                    {{ number_format($activity->amount / 1000) }}k</span>
                            </p>
                            <p class="text-xs text-slate-500 mt-0.5 truncate max-w-[200px]">
                                {{ $activity->project->title ?? 'Proyek' }}
                            </p>
                            <p class="text-[10px] text-slate-400 mt-1">
                                {{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-slate-400 text-sm">Belum ada aktivitas.</div>
                @endforelse
            </div>

            <a href="#"
                class="block mt-6 text-center text-sm font-medium text-emerald-600 hover:text-emerald-700">Lihat Semua
                Transaksi &rarr;</a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('donationChart').getContext('2d');

            // Data dari Controller Laravel
            const rawData = @json($chartData);

            // Mapping Data
            const labels = rawData.map(item => item.month);
            const data = rawData.map(item => item.total_amount);

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Total Donasi (Rp)',
                        data: data,
                        backgroundColor: '#10b981', // Emerald-500
                        borderRadius: 6,
                        barThickness: 30,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f1f5f9'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection
