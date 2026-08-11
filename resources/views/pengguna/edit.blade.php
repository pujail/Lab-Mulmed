@extends('layouts.app')
@section('title', 'Edit Pengguna')
@section('page-title', 'Modifikasi Akun')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden max-w-2xl mx-auto">
    <div class="p-6 border-b border-gray-100 bg-gray-50 flex items-center gap-3">
        <a href="{{ route('pengguna.index') }}" class="text-gray-400 hover:text-[#0f3a5c]"><i class="fas fa-arrow-left text-lg"></i></a>
        <h2 class="font-bold text-gray-800 text-lg">Ubah Akun: {{ $user->name }}</h2>
    </div>

    <form action="{{ route('pengguna.update', $user) }}" method="POST" class="p-6 md:p-8">
        @csrf
        @method('PUT')

        <div class="space-y-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Hak Akses (Role)</label>
                <select name="role" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none">
                    <option value="siswa" {{ $user->role == 'siswa' ? 'selected' : '' }}>Siswa / Anggota Lab</option>
                    <option value="operator" {{ $user->role == 'operator' ? 'selected' : '' }}>Operator Produksi</option>
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Administrator Sistem</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Kata Sandi Baru <span class="text-xs text-gray-400 font-normal">(Kosongkan jika tidak ingin diganti)</span></label>
                <input type="password" name="password" placeholder="••••••••" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none">
            </div>
        </div>

        <div class="mt-8 flex justify-end gap-3 border-t border-gray-100 pt-6">
            <a href="{{ route('pengguna.index') }}" class="px-5 py-2 bg-gray-100 text-gray-600 font-semibold rounded-lg hover:bg-gray-200 transition">Batal</a>
            <button type="submit" class="px-6 py-2 bg-[#0f3a5c] text-white font-semibold rounded-lg hover:bg-[#1d6fa0] transition shadow-md">Simpan Pembaruan</button>
        </div>
    </form>
</div>
@endsection