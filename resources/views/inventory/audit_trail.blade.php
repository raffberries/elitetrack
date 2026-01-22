<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EliteTrack | Audit Trail</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-dot { background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 30px 30px; }
    </style>
</head>
<body class="bg-white text-slate-900 antialiased bg-dot">

    <div class="max-w-7xl mx-auto min-h-screen flex flex-col pb-20">
        @include('layouts.navigation')

        <main class="flex-1 py-16 px-8 md:px-12">
            <header class="mb-16">
                <h2 class="text-5xl font-[900] tracking-tighter uppercase leading-none text-slate-900">AUDIT <span class="text-blue-600 italic">TRAIL</span></h2>
                <p class="mt-4 text-[11px] font-black uppercase tracking-[0.3em] text-slate-400">Complete Stock Mutation History</p>
            </header>

            <div class="bg-white border border-slate-100 rounded-[3rem] shadow-2xl overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="px-10 py-8 text-[10px] font-black text-slate-400 uppercase tracking-widest">Timestamp</th>
                            <th class="px-10 py-8 text-[10px] font-black text-slate-400 uppercase tracking-widest">Operator</th>
                            <th class="px-10 py-8 text-[10px] font-black text-slate-400 uppercase tracking-widest">Asset Name</th>
                            <th class="px-10 py-8 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Type</th>
                            <th class="px-10 py-8 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Qty</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($logs as $log)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-10 py-8 font-bold text-slate-400 text-[11px] uppercase tracking-tighter">
                                {{ $log->created_at->format('d M Y | H:i:s') }}
                            </td>
                            <td class="px-10 py-8 font-black text-slate-900 uppercase italic">
                                {{ $log->user->name }}
                            </td>
                            <td class="px-10 py-8">
                                <span class="font-bold text-slate-700 block">{{ $log->item->name }}</span>
                                <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest italic">{{ $log->item->part_number }}</span>
                            </td>
                            <td class="px-10 py-8 text-center">
                                <span class="px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest 
                                    {{ $log->type === 'in' ? 'bg-blue-100 text-blue-600' : 'bg-rose-100 text-rose-600' }}">
                                    STOCK {{ strtoupper($log->type) }}
                                </span>
                            </td>
                            <td class="px-10 py-8 text-right font-[900] text-lg {{ $log->type === 'in' ? 'text-blue-600' : 'text-rose-600' }}">
                                {{ $log->type === 'in' ? '+' : '-' }}{{ $log->quantity }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                <div class="px-10 py-8 bg-slate-50/50 border-t border-slate-100">
                    {{ $logs->links() }}
                </div>
            </div>
        </main>
    </div>
</body>
</html>