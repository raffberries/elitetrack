<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EliteTrack | Secure Authorization</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white min-h-screen flex items-center justify-center p-6 selection:bg-blue-600 selection:text-white">
    <div class="fixed inset-0 pointer-events-none bg-[radial-gradient(#cbd5e1_1.5px,transparent_1.5px)] [background-size:32px_32px]"></div>

    <div class="relative z-10 w-full max-w-md">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-[900] tracking-tighter uppercase italic text-slate-900">ELITE<span class="text-blue-600">TRACK</span></h1>
        </div>

        <div class="bg-white p-10 rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-slate-100">
            <div class="mb-8 text-center">
                <h2 class="text-lg font-[900] text-slate-800 uppercase tracking-tight">System Authorization</h2>
                <p class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em] mt-1 italic">Industrial Inventory Node</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 bg-rose-50 border border-rose-100 text-rose-600 text-[10px] font-black uppercase rounded-2xl tracking-widest">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf 
                
                <div class="space-y-5">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">Operator ID</label>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus 
                               class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-blue-600 focus:bg-white outline-none font-bold transition text-slate-800">
                    </div>
                    
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">Access Key</label>
                        <input type="password" name="password" required 
                               class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-blue-600 focus:bg-white outline-none font-bold transition text-slate-800">
                    </div>
                </div>

                <div class="flex items-center justify-between px-1">
                    <label class="flex items-center text-[10px] text-slate-500 font-black uppercase tracking-widest cursor-pointer">
                        <input type="checkbox" name="remember" class="mr-2 rounded border-slate-300 text-blue-600 focus:ring-blue-600"> Remember Device
                    </label>
                </div>

                <button type="submit" class="w-full py-5 bg-slate-900 text-white font-[900] rounded-2xl hover:bg-blue-600 transition-all duration-300 uppercase tracking-widest text-[11px] shadow-lg shadow-slate-200">
                    Authorize Sign In
                </button>
            </form>
        </div>
        
        <p class="text-center mt-10 text-slate-400 text-[9px] font-black uppercase tracking-[0.3em]">
            &copy; 2026 Rafi Algihari &bull; United Tractors Ecosystem
        </p>
    </div>
</body>
</html>