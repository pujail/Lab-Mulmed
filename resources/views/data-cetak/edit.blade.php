@extends('layouts.app')
@section('title', 'Edit Pesanan Cetak')
@section('page-title', 'Ubah Data Pesanan')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden max-w-4xl mx-auto">
    <div class="p-6 border-b border-gray-100 bg-gray-50 flex items-center gap-3">
        <a href="{{ route('data-cetak.index') }}" class="text-gray-400 hover:text-[#0f3a5c]"><i class="fas fa-arrow-left text-lg"></i></a>
        <h2 class="font-bold text-gray-800 text-lg">Ubah Data Pesanan: {{ $dataCetak->kode_cetak }}</h2>
    </div>

    <form action="{{ route('data-cetak.update', $dataCetak) }}" method="POST" enctype="multipart/form-data" class="p-6 md:p-8">
        @csrf
        @method('PUT')

        @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-600 p-4 rounded-lg mb-6 text-sm">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Klien / Pemohon <span class="text-red-500">*</span></label>
                <input type="text" name="nama_pemohon" value="{{ old('nama_pemohon', $dataCetak->nama_pemohon) }}" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#0f3a5c]">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Dokumen / Desain <span class="text-red-500">*</span></label>
                <input type="text" name="nama_dokumen" value="{{ old('nama_dokumen', $dataCetak->nama_dokumen) }}" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#0f3a5c]">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Pesanan <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_cetak" value="{{ old('tanggal_cetak', $dataCetak->tanggal_cetak->format('Y-m-d')) }}" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#0f3a5c]">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori Barang <span class="text-red-500">*</span></label>
                <select name="jenis_cetak" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#0f3a5c]">
                    <option value="dokumen" {{ old('jenis_cetak', $dataCetak->jenis_cetak) == 'dokumen' ? 'selected' : '' }}>Dokumen (HVS/Kertas Biasa)</option>
                    <option value="poster" {{ old('jenis_cetak', $dataCetak->jenis_cetak) == 'poster' ? 'selected' : '' }}>Poster</option>
                    <option value="banner" {{ old('jenis_cetak', $dataCetak->jenis_cetak) == 'banner' ? 'selected' : '' }}>Banner / Spanduk</option>
                    <option value="foto" {{ old('jenis_cetak', $dataCetak->jenis_cetak) == 'foto' ? 'selected' : '' }}>Cetak Foto</option>
                    <option value="lainnya" {{ old('jenis_cetak', $dataCetak->jenis_cetak) == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>
        </div>

        <div class="border-t border-gray-100 my-8 pt-8 grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Ukuran Standar <span class="text-red-500">*</span></label>
                <select name="ukuran_kertas" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#0f3a5c]">
                    @foreach(['A4', 'F4', 'A3', 'A2', '10R', 'Custom'] as $ukuran)
                        <option value="{{ $ukuran }}" {{ old('ukuran_kertas', $dataCetak->ukuran_kertas) == $ukuran ? 'selected' : '' }}>{{ $ukuran == 'Custom' ? 'Ukuran Custom' : $ukuran }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Ukuran Custom (Bila ada)</label>
                <input type="text" name="ukuran_custom" value="{{ old('ukuran_custom', $dataCetak->ukuran_custom) }}" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#0f3a5c]">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Mode Warna <span class="text-red-500">*</span></label>
                <select name="mode_warna" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#0f3a5c]">
                    <option value="warna" {{ old('mode_warna', $dataCetak->mode_warna) == 'warna' ? 'selected' : '' }}>Full Color (Warna)</option>
                    <option value="hitam_putih" {{ old('mode_warna', $dataCetak->mode_warna) == 'hitam_putih' ? 'selected' : '' }}>Hitam Putih (B/W)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Halaman/Meter <span class="text-red-500">*</span></label>
                <input type="number" name="jumlah_lembar" value="{{ old('jumlah_lembar', $dataCetak->jumlah_lembar) }}" min="1" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Eksemplar/Copy <span class="text-red-500">*</span></label>
                <input type="number" name="jumlah_eksemplar" value="{{ old('jumlah_eksemplar', $dataCetak->jumlah_eksemplar) }}" min="1" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Status Alur Kerja <span class="text-red-500">*</span></label>
                <select name="status" required class="w-full px-4 py-2 border border-amber-300 bg-amber-50 rounded-lg font-bold text-gray-800 focus:outline-none focus:ring-2 focus:ring-amber-200">
                    <option value="antrian" {{ $dataCetak->status == 'antrian' ? 'selected' : '' }}>Antrian (Belum Diproses)</option>
                    <option value="proses" {{ $dataCetak->status == 'proses' ? 'selected' : '' }}>Dalam Proses Produksi</option>
                    <option value="selesai" {{ $dataCetak->status == 'selesai' ? 'selected' : '' }}>Selesai & Siap Diambil</option>
                    <option value="dibatalkan" {{ $dataCetak->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
        </div>

        <div class="border-t border-gray-100 my-8 pt-8">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Catatan Tambahan Produksi</label>
            <textarea name="keterangan" rows="3" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none">{{ old('keterangan', $dataCetak->keterangan) }}</textarea>
        </div>

        <div class="mt-8 flex justify-end gap-3">
            <a href="{{ route('data-cetak.index') }}" class="px-6 py-2.5 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">Batal</a>
            <button type="submit" class="px-8 py-2.5 bg-[#0f3a5c] text-white font-semibold rounded-lg hover:bg-[#1d6fa0] transition shadow-md">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection