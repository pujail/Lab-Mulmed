@extends('layouts.app')
@section('title', 'Tambah Pesanan Cetak')
@section('page-title', 'Input Pesanan Baru')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden max-w-4xl mx-auto">
    <div class="p-6 border-b border-gray-100 bg-gray-50 flex items-center gap-3">
        <a href="{{ route('data-cetak.index') }}" class="text-gray-400 hover:text-[#0f3a5c]"><i class="fas fa-arrow-left text-lg"></i></a>
        <h2 class="font-bold text-gray-800 text-lg">Formulir Pendaftaran Cetak & Desain</h2>
    </div>

    <form action="{{ route('data-cetak.store') }}" method="POST" enctype="multipart/form-data" class="p-6 md:p-8">
        @csrf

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
                <input type="text" name="nama_pemohon" value="{{ old('nama_pemohon') }}" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#0f3a5c]">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Dokumen / Desain <span class="text-red-500">*</span></label>
                <input type="text" name="nama_dokumen" value="{{ old('nama_dokumen') }}" required placeholder="Misal: Spanduk Seminar Nasional" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#0f3a5c]">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Pesanan <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_cetak" value="{{ old('tanggal_cetak', date('Y-m-d')) }}" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#0f3a5c]">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori Barang <span class="text-red-500">*</span></label>
                <select name="jenis_cetak" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#0f3a5c]">
                    <option value="dokumen">Dokumen (HVS/Kertas Biasa)</option>
                    <option value="poster">Poster</option>
                    <option value="banner">Banner / Spanduk</option>
                    <option value="foto">Cetak Foto</option>
                    <option value="lainnya">Lainnya (ID Card, Tumbler, dll)</option>
                </select>
            </div>
        </div>

        <div class="border-t border-gray-100 my-8 pt-8 grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Ukuran Standar <span class="text-red-500">*</span></label>
                <select name="ukuran_kertas" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#0f3a5c]">
                    <option value="A4">A4</option>
                    <option value="F4">F4</option>
                    <option value="A3">A3</option>
                    <option value="A2">A2</option>
                    <option value="10R">10R</option>
                    <option value="Custom">Ukuran Custom (Ketik di bawah)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Ukuran Custom (Bila ada)</label>
                <input type="text" name="ukuran_custom" value="{{ old('ukuran_custom') }}" placeholder="Contoh: 3x1 Meter" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#0f3a5c]">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Mode Warna <span class="text-red-500">*</span></label>
                <select name="mode_warna" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#0f3a5c]">
                    <option value="warna">Full Color (Warna)</option>
                    <option value="hitam_putih">Hitam Putih (B/W)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Halaman/Meter <span class="text-red-500">*</span></label>
                <input type="number" name="jumlah_lembar" value="{{ old('jumlah_lembar', 1) }}" min="1" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#0f3a5c]">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Eksemplar/Copy <span class="text-red-500">*</span></label>
                <input type="number" name="jumlah_eksemplar" value="{{ old('jumlah_eksemplar', 1) }}" min="1" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#0f3a5c]">
            </div>
        </div>

        <div class="border-t border-gray-100 my-8 pt-8">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Unggah File Mentahan / Dokumen (Opsional)</label>
            <input type="file" name="file_dokumen" class="w-full px-4 py-2 bg-white border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#0f3a5c] mb-6">
            
            <label class="block text-sm font-semibold text-gray-700 mb-2">Catatan Tambahan untuk Operator</label>
            <textarea name="keterangan" rows="3" placeholder="Misal: Tolong kertasnya dilaminasi doff ya..." class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#0f3a5c]">{{ old('keterangan') }}</textarea>
        </div>

        <div class="mt-8 flex justify-end gap-3">
            <a href="{{ route('data-cetak.index') }}" class="px-6 py-2.5 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">Batal</a>
            <button type="submit" class="px-8 py-2.5 bg-[#0f3a5c] text-white font-semibold rounded-lg hover:bg-[#1d6fa0] transition shadow-md">Simpan ke Antrean</button>
        </div>
    </form>
</div>
@endsection