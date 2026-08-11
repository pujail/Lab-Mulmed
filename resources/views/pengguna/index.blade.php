@extends('layouts.app')
@section('title', 'Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('header-actions')
    <a href="{{ route('pengguna.create') }}" class="bg-[#0f3a5c] text-white px-4 py-2 rounded-lg font-medium hover:bg-[#1d6fa0] transition flex items-center gap-2 shadow-sm">
        <i class="fas fa-plus"></i> Tambah Pengguna
    </a>
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-500 uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-4 font-medium">Nama Pengguna</th>
                    <th class="px-6 py-4 font-medium">Email Terdaftar</th>
                    <th class="px-6 py-4 font-medium">Hak Akses (Role)</th>
                    <th class="px-6 py-4 font-medium">Tanggal Bergabung</th>
                    <th class="px-6 py-4 text-center font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-white text-xs
                                @if($user->role == 'admin') bg-purple-500 
                                @elseif($user->role == 'operator') bg-blue-500 
                                @else bg-green-500 @endif">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <span class="font-bold text-gray-800">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $user->email }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold capitalize
                            @if($user->role == 'admin') bg-purple-100 text-purple-700 
                            @elseif($user->role == 'operator') bg-blue-100 text-blue-700 
                            @else bg-green-100 text-green-700 @endif">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-500 text-xs"><i class="fas fa-calendar-alt mr-1"></i> {{ $user->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-4">
                            <a href="{{ route('pengguna.edit', $user) }}" class="text-amber-500 hover:text-amber-700 transition" title="Edit Akun"><i class="fas fa-edit text-lg"></i></a>
                            
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('pengguna.destroy', $user) }}" onsubmit="return confirm('Yakin ingin menghapus akun pengguna ini?')" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 transition" title="Hapus Akun"><i class="fas fa-trash text-lg"></i></button>
                            </form>
                            @else
                            <span class="text-gray-300" title="Tidak bisa menghapus akun sendiri"><i class="fas fa-trash text-lg"></i></span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-10 text-center text-gray-500">Belum ada data pengguna lainnya.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($users->hasPages())
    <div class="p-4 border-t border-gray-100 bg-white">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection