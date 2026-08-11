@extends('layouts.app')
@section('title', 'Data Cetak')
@section('page-title', 'Manajemen Data Cetak')

@section('header-actions')
    <a href="{{ route('data-cetak.create') }}" class="bg-[#0f3a5c] text-white px-4 py-2 rounded-lg font-medium hover:bg-[#1d6fa0] transition flex items-center gap-2 shadow-sm">
        <i class="fas fa-plus"></i> Tambah Pesanan
    </a>
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="p-5 border-b border-gray-100 bg-gray-50 flex flex-wrap gap-4 items-center justify-between">
        <form action="{{ route('data-cetak.index') }}" method="GET" class="flex flex-wrap gap-3 w-full md:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pemohon/dokumen..." class="px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#0f3a5c] min-w-[250px]">
            <select name="status" class="px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#0f3a5c]">
                <option value="">Semua Status</option>
                <option value="antrian" {{ request('status') == 'antrian' ? 'selected' : '' }}>Antrian</option>
                <option value="proses" {{ request('status') == 'proses' ? 'selected' : '' }}>Diproses</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-700 transition">Filter</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-500 uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-4 font-medium">Kode & Tanggal</th>
                    <th class="px-6 py-4 font-medium">Pemohon & Dokumen</th>
                    <th class="px-6 py-4 font-medium">Spesifikasi</th>
                    <th class="px-6 py-4 font-medium">Status</th>
                    <th class="px-6 py-4 text-center font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($data as $item)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <div class="font-bold text-[#0f3a5c]">{{ $item->kode_cetak }}</div>
                        <div class="text-xs text-gray-500 mt-1"><i class="fas fa-calendar-alt mr-1"></i> {{ $item->tanggal_cetak->format('d/m/Y') }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-800">{{ $item->nama_pemohon }}</div>
                        <div class="text-xs text-gray-500 mt-1">{{ $item->nama_dokumen }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-xs">
                            <span class="font-semibold uppercase text-gray-700">{{ $item->jenis_cetak }}</span> | {{ $item->ukuran_display }}<br>
                            <span class="text-gray-500 mt-1 inline-block">{{ $item->jumlah_lembar }} lbr x {{ $item->jumlah_eksemplar }} copy</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold text-white 
                            @if($item->status == 'selesai') bg-green-500 
                            @elseif($item->status == 'proses') bg-blue-500 
                            @elseif($item->status == 'dibatalkan') bg-red-500 
                            @else bg-amber-500 @endif">
                            {{ $item->status_label }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-4">
                            <a href="{{ route('data-cetak.edit', $item) }}" class="text-blue-500 hover:text-blue-700 transition" title="Edit Pesanan"><i class="fas fa-edit text-lg"></i></a>
                            <form action="{{ route('data-cetak.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data pesanan ini?');" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 transition" title="Hapus"><i class="fas fa-trash text-lg"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-10 text-center text-gray-500">Belum ada pesanan cetak yang terdaftar.</td></tr>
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