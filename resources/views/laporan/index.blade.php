@extends('layouts.app')
@section('title', 'Laporan')
@section('page-title', 'Laporan Ringkasan Operasional')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
        <h4 class="text-xs font-bold uppercase text-gray-400 tracking-wider mb-2">Total Produksi Cetak</h4>
        <p class="text-3xl font-black text-gray-800">{{ $summary->total_lembar ?? 0 }} <span class="text-sm font-normal text-gray-500">Lembar/Item</span></p>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
        <h4 class="text-xs font-bold uppercase text-gray-400 tracking-wider mb-2">Rasio Penyelesaian Kerja</h4>
        <p class="text-3xl font-black text-green-600">{{ $summary->total > 0 ? round(($summary->total_selesai / $summary->total) * 100) : 0 }}%</p>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
        <div>
            <h4 class="text-xs font-bold uppercase text-gray-400 tracking-wider mb-1">Unduh Rekap Berkas</h4>
            <p class="text-xs text-gray-500">Format file .CSV (Excel)</p>
        </div>
        <a href="{{ route('laporan.export') }}" class="bg-emerald-600 text-white px-4 py-2.5 rounded-xl font-bold hover:bg-emerald-700 transition shadow-sm flex items-center gap-2">
            <i class="fas fa-file-excel text-lg"></i> Ekspor CSV
        </a>
    </div>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="p-5 border-b border-gray-100 bg-gray-50">
        <h3 class="font-bold text-gray-800 text-base"><i class="fas fa-history mr-2 text-gray-400"></i>Log Riwayat Semua Cetakan</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-500 uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-4">Kode</th>
                    <th class="px-6 py-4">Pemohon</th>
                    <th class="px-6 py-4">Dokumen</th>
                    <th class="px-6 py-4">Volume (Lembar)</th>
                    <th class="px-6 py-4">Status Akhir</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($data as $item)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-bold text-gray-700">{{ $item->kode_cetak }}</td>
                    <td class="px-6 py-4 text-gray-800 font-medium">{{ $item->nama_pemohon }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $item->nama_dokumen }}</td>
                    <td class="px-6 py-4 font-semibold text-gray-700">{{ $item->jumlah_lembar * $item->jumlah_eksemplar }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold text-white 
                            @if($item->status == 'selesai') bg-green-500 @elseif($item->status == 'proses') bg-blue-500 @else bg-gray-400 @endif">
                            {{ $item->status_label }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">Belum ada riwayat aktivitas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($data->hasPages())
    <div class="p-4 border-t border-gray-100 bg-white">
        {{ $data->links() }}
    </div>
    @endif
</div>
@endsection