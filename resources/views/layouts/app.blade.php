<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SIPOC Lab</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden text-gray-800 font-sans">
    
<aside class="w-64 bg-[#14452F] text-white flex flex-col shadow-xl z-20 border-r border-[#C69C38]/20">
        <div class="p-6 text-center bg-white border-b-4 border-[#C69C38]">
            <h2 class="font-serif font-black text-xl text-[#14452F] tracking-wide leading-tight">
                LABORATORIUM
                <span class="block text-sm font-normal text-black tracking-widest mt-1">Multimedia Experimental</span>
            </h2>
        </div>
        
        <nav class="flex-1 p-4 space-y-2 overflow-y-auto mt-4">
            <a href="{{ route('dashboard') }}" class="block p-3 rounded-lg hover:bg-[#C69C38] hover:text-white transition-all duration-300 font-medium"><i class="fas fa-home w-6"></i> Dashboard</a>
            <a href="{{ route('data-cetak.index') }}" class="block p-3 rounded-lg hover:bg-[#C69C38] hover:text-white transition-all duration-300 font-medium"><i class="fas fa-print w-6"></i> Data Cetak</a>
            <a href="{{ route('laporan.index') }}" class="block p-3 rounded-lg hover:bg-[#C69C38] hover:text-white transition-all duration-300 font-medium"><i class="fas fa-file-alt w-6"></i> Laporan</a>
            
            @if(auth()->user()->isAdmin())
                <a href="{{ route('pengguna.index') }}" class="block p-3 rounded-lg hover:bg-[#C69C38] hover:text-white transition-all duration-300 font-medium"><i class="fas fa-users w-6"></i> Pengguna</a>
            @endif
        </nav>
        <div class="p-4 border-t border-white/10">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-left p-3 rounded-lg hover:bg-red-600/90 text-red-100 transition-all duration-300 font-medium"><i class="fas fa-sign-out-alt w-6"></i> Keluar Sistem</button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        <header class="bg-white shadow-sm p-5 flex justify-between items-center z-10">
            <h1 class="text-xl font-bold text-gray-700">@yield('page-title')</h1>
            <div class="flex items-center gap-4">
                @yield('header-actions')
                <div class="bg-blue-50 px-4 py-2 rounded-full border border-blue-100">
                    <span class="font-semibold text-[#0f3a5c]">{{ auth()->user()->name }}</span> 
                    <span class="text-xs text-gray-500 uppercase ml-1">({{ auth()->user()->role }})</span>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-x-hidden overflow-y-auto p-6">
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm" role="alert">
                    <p class="font-medium"><i class="fas fa-check-circle mr-2"></i> {{ session('success') }}</p>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm" role="alert">
                    <p class="font-medium"><i class="fas fa-exclamation-triangle mr-2"></i> {{ session('error') }}</p>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>