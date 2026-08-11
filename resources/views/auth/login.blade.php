<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal - Laboratorium Multimedia Experimental</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400;1,700&family=Inter:wght@300;400;500;600&display=swap');
        
        .font-serif { font-family: 'Playfair Display', serif; }
        .font-sans { font-family: 'Inter', sans-serif; }
        
        .input-premium {
            background: transparent;
            border: none;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            border-radius: 0;
            color: white;
            padding-left: 0;
            padding-bottom: 12px;
            transition: all 0.5s ease;
        }
        .input-premium:focus {
            outline: none;
            border-bottom-color: #C69C38;
            box-shadow: none;
        }
        .input-premium::placeholder {
            color: rgba(255,255,255,0.2);
            font-weight: 300;
        }
        
        .bg-noise {
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
            opacity: 0.05;
            pointer-events: none;
        }
        
        /* Mencegah layout lompat saat animasi mengetik berjalan */
        .typing-container {
            min-height: 180px; 
        }
        @media (min-width: 768px) { .typing-container { min-height: 250px; } }
        @media (min-width: 1024px) { .typing-container { min-height: 320px; } }
    </style>
</head>
<body class="bg-[#14452F] text-white font-sans h-screen overflow-hidden relative selection:bg-[#C69C38] selection:text-[#14452F]">
    
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1600132806370-bf17e65e942f?q=80&w=2000&auto=format&fit=crop" class="w-full h-full object-cover opacity-20 mix-blend-luminosity transform scale-105">
        <div class="absolute inset-0 bg-gradient-to-r from-[#0a2418] via-[#14452F]/95 to-[#14452F]/60"></div>
    </div>
    <div class="absolute inset-0 z-0 bg-noise mix-blend-overlay"></div>

    <header class="relative z-20 flex justify-between items-center p-8 lg:px-16 w-full">
        <div class="flex items-center gap-1">
            <img src="{{ asset('Logo.png') }}" alt="Logo Malikussaleh Advertising" class="h-20 lg:h-28 object-contain drop-shadow-[0_10px_15px_rgba(0,0,0,0.4)] transition-transform duration-500 hover:scale-105">
            <div class="hidden md:block -ml-4">
                <p class="text-xs lg:text-sm tracking-[0.3em] text-[#C69C38] uppercase font-bold mb-1">Laboratorium</p>
                <h1 class="font-sans font-bold text-lg lg:text-xl tracking-widest text-white/90 uppercase">Multimedia Experimental</h1>
            </div>
        </div>
        <nav class="hidden lg:flex gap-12 text-[11px] font-bold tracking-[0.2em] text-white/50 uppercase">
            <a href="#" class="text-white relative after:content-[''] after:absolute after:-bottom-2 after:left-0 after:w-full after:h-[2px] after:bg-[#C69C38]">Portal Staff</a>
        </nav>
    </header>

    <main class="relative z-10 flex flex-col lg:flex-row h-[calc(100vh-140px)] items-center px-8 lg:px-16 max-w-[1920px] mx-auto">
        
        <div class="w-full lg:w-[40%] flex flex-col justify-center pr-0 lg:pr-12 mb-12 lg:mb-0">
            <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl p-10 lg:p-12 shadow-[0_8px_32px_rgba(0,0,0,0.3)] relative overflow-hidden group">
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-[#C69C38] rounded-full blur-[80px] opacity-10 group-hover:opacity-30 transition-opacity duration-700"></div>

                <div class="relative z-10 mb-10">
                    <h3 class="font-serif text-3xl lg:text-4xl text-white mb-3">Akses Portal.</h3>
                    <p class="text-white/50 text-sm font-light leading-relaxed">Silakan masukkan kredensial operasional Anda.</p>
                </div>

                <form action="{{ route('login') }}" method="POST" class="space-y-8 w-full relative z-10">
                    @csrf
                    @if($errors->any())
                        <div class="text-[#C69C38] text-sm font-medium flex items-center gap-3 border-l-2 border-[#C69C38] pl-4 mb-4">
                            <i class="fas fa-exclamation-triangle"></i>
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="relative group/input">
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-[#C69C38] mb-2 font-bold transition-colors group-focus-within/input:text-white">Email Operasional</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="input-premium w-full text-lg" placeholder="••••••••" required autofocus>
                    </div>
                    
                    <div class="relative group/input mt-8">
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-[#C69C38] mb-2 font-bold transition-colors group-focus-within/input:text-white">Kata Sandi</label>
                        <input type="password" name="password" class="input-premium w-full text-lg" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="w-full group/btn relative overflow-hidden bg-[#C69C38] text-[#14452F] font-bold tracking-[0.2em] uppercase text-xs py-5 mt-8 rounded-xl flex justify-between items-center px-8 transition-all hover:shadow-[0_0_30px_rgba(198,156,56,0.3)]">
                        <span class="relative z-10">Masuk Sistem</span>
                        <i class="fas fa-arrow-right relative z-10 transform group-hover/btn:translate-x-1 transition-transform duration-300 text-lg"></i>
                        <div class="absolute inset-0 bg-white transform scale-x-0 origin-left group-hover/btn:scale-x-100 transition-transform duration-500 ease-out z-0"></div>
                    </button>
                </form>
            </div>
        </div>

        <div class="w-full lg:w-[60%] flex flex-col justify-center items-start lg:items-end text-left lg:text-right pl-0 lg:pl-10 lg:-mt-16">
            <div class="flex items-center gap-4 mb-6 lg:mb-8 lg:flex-row-reverse">
                <span class="w-12 h-[1px] bg-[#C69C38]"></span>
                <p class="text-[#C69C38] tracking-[0.3em] uppercase text-[10px] font-bold">Universitas Malikussaleh</p>
            </div>
            
            <h2 class="typing-container font-serif text-5xl md:text-7xl lg:text-[6.5rem] font-black leading-[1.05] tracking-tight mb-8">
                <span id="typed-text"></span>
            </h2>
            
            <p class="text-white/50 text-lg md:text-xl max-w-lg font-light leading-relaxed">
                Sistem pendataan cetak & manajemen operasional terintegrasi untuk mendukung kreativitas tanpa batas.
            </p>
        </div>
    </main>

    <div class="absolute bottom-8 right-8 lg:right-16 flex gap-8 text-white/30 text-[10px] font-bold tracking-[0.2em] uppercase">
        <a href="#" class="hover:text-[#C69C38] transition-colors">Instagram</a>
        <a href="#" class="hover:text-[#C69C38] transition-colors">Twitter</a>
        <a href="#" class="hover:text-[#C69C38] transition-colors">Email</a>
    </div>

    <script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var typed = new Typed('#typed-text', {
                // Teks lengkap beserta format warna dan garis bawahnya
                strings: [
                    'Menciptakan<br><span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-400">Visual</span> &amp;<br><span class="text-[#C69C38] italic font-medium relative inline-block">Mahakarya.<svg class="absolute w-full h-3 -bottom-2 left-0 text-[#C69C38]/40" viewBox="0 0 100 10" preserveAspectRatio="none"><path d="M0 5 Q 50 10 100 5" fill="none" stroke="currentColor" stroke-width="2"/></svg></span>'
                ],
                typeSpeed: 65,      // Kecepatan ketikan
                startDelay: 500,    // Tunggu 0.5 detik sebelum mulai mengetik
                showCursor: true,   // Menampilkan garis kursor berkedip
                cursorChar: '<span class="text-[#C69C38] font-light">|</span>',
                onComplete: function(self) {
                    // Sembunyikan kursor secara perlahan setelah selesai mengetik
                    setTimeout(function() {
                        document.querySelector('.typed-cursor').style.opacity = '0';
                        document.querySelector('.typed-cursor').style.transition = 'opacity 1s ease';
                    }, 1500);
                }
            });
        });
    </script>
</body>
</html>