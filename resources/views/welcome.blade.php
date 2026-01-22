<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EliteTrack | Smart Inventory System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-dot {
            background-image: radial-gradient(#cbd5e1 1.5px, transparent 1.5px);
            background-size: 32px 32px;
        }
    </style>
</head>
<body class="bg-white text-slate-900 antialiased bg-dot">

    <div class="relative min-h-screen flex flex-col max-w-7xl mx-auto">
        
        <nav class="w-full px-8 md:px-12 py-12 flex justify-between items-center relative z-20">
            <div class="flex items-center gap-3 group cursor-pointer">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-200 group-hover:scale-110 transition-transform">
                    <i class="fas fa-layer-group text-white text-xs"></i>
                </div>
                <span class="text-2xl font-[900] tracking-tighter uppercase italic">ELITE<span class="text-blue-600">TRACK</span></span>
            </div>
            
            <div class="flex items-center">
                <a href="{{ route('login') }}" class="px-10 py-3.5 bg-white border-2 border-slate-900 text-slate-900 text-[11px] font-[900] rounded-full hover:bg-slate-900 hover:text-white transition-all uppercase tracking-widest shadow-sm">
                    Sign In
                </a>
            </div>
        </nav>

        <main class="flex-1 w-full px-8 md:px-12 flex flex-col justify-center relative z-10 py-16">
            <div class="max-w-4xl space-y-12">
                
                <div class="inline-flex items-center gap-3 px-4 py-2 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-[10px] font-[900] uppercase tracking-[0.2em]">
                    <span class="flex h-2 w-2 rounded-full bg-blue-600 animate-pulse"></span>
                    Asset Management Ecosystem
                </div>

                <div class="space-y-2">
                    <h1 class="text-6xl md:text-[100px] font-[900] leading-[0.9] tracking-tighter text-slate-900">
                        DRIVE PRECISION
                    </h1>
                    <h1 class="text-6xl md:text-[100px] font-[900] leading-[0.9] tracking-tighter text-blue-600 italic">
                        INVENTORY OPS.
                    </h1>
                </div>

                <p class="text-slate-500 text-sm md:text-base max-w-lg leading-relaxed font-bold">
                    Sistem kendali inventaris cerdas yang dirancang untuk menjaga reliabilitas suku cadang alat berat dan efisiensi logistik perusahaan global.
                </p>

                <div class="flex flex-wrap items-center gap-10 pt-6">
                    <a href="{{ route('login') }}" class="group flex items-center justify-center px-12 py-6 bg-slate-900 text-white text-[12px] font-[900] rounded-2xl hover:bg-blue-600 hover:shadow-2xl hover:shadow-blue-200 transition-all duration-300 uppercase tracking-widest min-w-[260px] whitespace-nowrap">
                        Access Platform
                        <i class="fas fa-arrow-right ml-4 group-hover:translate-x-2 transition-transform"></i>
                    </a>
                    
                    <div class="flex items-center gap-4 pl-10 border-l-2 border-slate-100">
                        <div class="flex -space-x-3">
                            <div class="w-10 h-10 rounded-full bg-slate-800 border-2 border-white flex items-center justify-center text-[10px] font-black text-white uppercase">RA</div>
                            <div class="w-10 h-10 rounded-full bg-blue-600 border-2 border-white flex items-center justify-center text-[10px] font-black text-white uppercase">UT</div>
                        </div>
                        <div class="flex flex-col">
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest leading-tight italic">Portfolio Project</p>
                            <p class="text-[11px] font-[900] text-slate-800 uppercase tracking-tighter">Identity Hub</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="w-full px-8 md:px-12 py-12 border-t border-slate-100 flex flex-col md:flex-row justify-between items-center gap-6 relative z-10 text-[10px] font-[900] text-slate-400 uppercase tracking-[0.3em]">
            <p>&copy; 2026 Rafi Algihari &bull; United Tractors Ecosystem</p>
            <div class="flex gap-10">
                <a href="#" class="hover:text-blue-600 transition-colors">LinkedIn</a>
                <a href="#" class="hover:text-blue-600 transition-colors">GitHub</a>
            </div>
        </footer>
    </div>
</body>
</html>