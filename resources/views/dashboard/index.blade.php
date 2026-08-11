@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard Operasional Cetak')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center">
        <div class="bg-blue-100 text-blue-600 w-14 h-14 rounded-xl flex items-center justify-center text-2xl mr-4"><i class="fas fa-print"></i></div>
        <div>
            <div class="text-gray-500 text-sm font-medium mb-1">Pesanan Hari Ini</div>
            <div class="text-3xl font-black text-gray-800">{{ $totalHariIni }}</div>
        </div>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center">
        <div class="bg-green-100 text-green-600 w-14 h-14 rounded-xl flex items-center justify-center text-2xl mr-4"><i class="fas fa-check-circle"></i></div>
        <div>
            <div class="text-gray-500 text-sm font-medium mb-1">Selesai Hari Ini</div>
            <div class="text-3xl font-black text-gray-800">{{ $totalSelesai }}</div>
        </div>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center">
        <div class="bg-amber-100 text-amber-600 w-14 h-14 rounded-xl flex items-center justify-center text-2xl mr-4"><i class="fas fa-hourglass-half"></i></div>
        <div>
            <div class="text-gray-500 text-sm font-medium mb-1">Status Antrean</div>
            <div class="text-3xl font-black text-gray-800">{{ $totalAntrian }}</div>
        </div>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center">
        <div class="bg-purple-100 text-purple-600 w-14 h-14 rounded-xl flex items-center justify-center text-2xl mr-4"><i class="fas fa-users"></i></div>
        <div>
            <div class="text-gray-500 text-sm font-medium mb-1">Total Pengguna</div>
            <div class="text-3xl font-black text-gray-800">{{ $totalPengguna }}</div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
        <h3 class="text-lg font-bold text-[#0f3a5c] mb-6"><i class="fas fa-chart-bar mr-2"></i> Tren Pesanan (7 Hari Terakhir)</h3>
        <div class="relative h-72">
            <canvas id="trendChart"></canvas>
        </div>
    </div>
    
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
        <h3 class="text-lg font-bold text-[#0f3a5c] mb-4"><i class="fas fa-clock mr-2"></i> Pesanan Terbaru</h3>
        <div class="overflow-hidden">
            <ul class="divide-y divide-gray-100">
                @forelse($dataTerbaru as $item)
                <li class="py-3 flex justify-between items-center">
                    <div>
                        <p class="text-sm font-bold text-gray-800">{{ $item->kode_cetak }}</p>
                        <p class="text-xs text-gray-500 mt-1 truncate w-32" title="{{ $item->nama_dokumen }}">{{ $item->nama_dokumen }}</p>
                    </div>
                    <div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold text-white 
                            @if($item->status == 'selesai') bg-green-500 
                            @elseif($item->status == 'proses') bg-blue-500 
                            @elseif($item->status == 'dibatalkan') bg-red-500 
                            @else bg-amber-500 @endif">
                            {{ $item->status_label }}
                        </span>
                    </div>
                </li>
                @empty
                <li class="py-4 text-center text-gray-500 text-sm">Belum ada data cetakan.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('trendChart').getContext('2d');
        const dataGrafik = @json($grafikData);
        
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: dataGrafik.map(item => item.label),
                datasets: [{
                    label: 'Total Pesanan (Lembar/Item)',
                    data: dataGrafik.map(item => item.total),
                    backgroundColor: '#5bc4f5',
                    borderRadius: 6,
                    barPercentage: 0.6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { 
                    y: { 
                        beginAtZero: true, 
                        ticks: { stepSize: 1 },
                        grid: { borderDash: [4, 4] }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>
@endsection