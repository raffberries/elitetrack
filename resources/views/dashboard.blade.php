<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EliteTrack | Analytics Node</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap');
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-dot { background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 30px 30px; }
    </style>
</head>
<body class="bg-white text-slate-900 antialiased bg-dot" x-data="{ openMutation: false, openAdd: false, itemName: '', itemId: '' }">

   <div class="max-w-7xl mx-auto min-h-screen flex flex-col pb-20">
        @include('layouts.navigation')

        <main class="flex-1 py-16">
            @if($lowStockItems->count() > 0)
            <div class="mb-12 p-6 bg-rose-50 border border-rose-100 rounded-[2rem] flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-rose-600 text-white rounded-xl flex items-center justify-center"><i class="fas fa-exclamation-triangle"></i></div>
                    <div>
                        <p class="text-[10px] font-black text-rose-600 uppercase tracking-widest leading-none mb-1">Attention Required</p>
                        <p class="text-sm font-bold text-rose-900 uppercase">Stok Kritis: {{ $lowStockItems->count() }} Unit Terdeteksi</p>
                    </div>
                </div>
            </div>
            @endif

            <header class="mb-16 text-center lg:text-left">
                <h2 class="text-5xl font-[900] tracking-tighter uppercase leading-none text-slate-900">ANALYTICS <span class="text-blue-600 italic">NODE</span></h2>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 mb-20">
                <div class="lg:col-span-2 bg-white p-10 border border-slate-100 rounded-[3rem] shadow-xl">
                    <h3 class="text-[11px] font-black uppercase tracking-[0.3em] text-slate-400 mb-8 italic">Operational Trend (In vs Out)</h3>
                    <canvas id="trendChart" height="120"></canvas>
                </div>
                <div class="bg-white p-10 border border-slate-100 rounded-[3rem] shadow-xl flex flex-col items-center">
                    <h3 class="text-[11px] font-black uppercase tracking-[0.3em] text-slate-400 mb-8 italic self-start">Stock Distribution</h3>
                    <canvas id="distChart"></canvas>
                </div>
            </div>

            <div class="bg-white border border-slate-100 rounded-[3rem] shadow-2xl overflow-hidden mb-20">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="px-10 py-8 text-[10px] font-black text-slate-400 uppercase tracking-widest">Asset Name</th>
                            <th class="px-10 py-8 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Current Qty</th>
                            <th class="px-10 py-8 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Synchronization</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($items as $item)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-10 py-8">
                                <span class="font-[900] text-slate-900 uppercase text-lg block leading-none mb-1">{{ $item->name }}</span>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic leading-none">Status: {{ $item->stock < 10 ? 'Critical' : 'Operational' }}</span>
                            </td>
                            <td class="px-10 py-8 text-center">
                                <span class="px-6 py-2.5 rounded-full bg-slate-900 text-white text-[10px] font-black uppercase">{{ $item->stock }} Units</span>
                            </td>
                            <td class="px-10 py-8 text-right flex justify-end gap-3 mt-4">
                                <button @click="openMutation = true; itemName = '{{ $item->name }}'; itemId = '{{ $item->id }}'" 
                                        class="px-8 py-4 bg-white border-2 border-slate-900 text-[10px] font-black rounded-2xl hover:bg-slate-900 hover:text-white transition uppercase tracking-widest">Modify</button>
                                <form action="{{ route('inventory.item.delete', $item->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="px-6 py-4 text-rose-500"><i class="fas fa-trash-alt"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </main>
    </div>

 <div x-show="openAdd" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-6 bg-slate-900/40 backdrop-blur-md">
    <div @click.away="openAdd = false" class="bg-white w-full max-w-md rounded-[3rem] p-12 shadow-2xl">
        <h3 class="text-2xl font-[900] text-slate-900 uppercase text-center mb-10">NEW <span class="text-blue-600 italic">UNIT</span></h3>
        <form action="{{ route('inventory.item.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-2">Unit Name</label>
                <input type="text" name="name" required class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold outline-none focus:ring-2 focus:ring-blue-600 transition">
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-2">Part Number</label>
                <input type="text" name="part_number" required placeholder="E.g. UT-MOD-01" class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold outline-none focus:ring-2 focus:ring-blue-600 transition">
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-2">Initial Stock</label>
                <input type="number" name="stock" required min="0" class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold outline-none focus:ring-2 focus:ring-blue-600 transition">
            </div>
            <button type="submit" class="w-full py-5 bg-slate-900 text-white text-[11px] font-black rounded-2xl uppercase tracking-widest shadow-xl hover:bg-blue-600 transition">Register Unit</button>
        </form>
    </div>
</div>

    <div x-show="openMutation" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-6 bg-slate-900/40 backdrop-blur-md">
        <div @click.away="openMutation = false" class="bg-white w-full max-w-md rounded-[3rem] p-12 shadow-2xl">
            <h3 class="text-2xl font-[900] text-slate-900 uppercase text-center mb-10 italic">Mutation <span class="text-blue-600">Log</span></h3>
            <p class="text-center text-[10px] font-black text-slate-400 uppercase mb-8">Target: <span class="text-slate-900" x-text="itemName"></span></p>
            <form action="{{ route('inventory.mutation') }}" method="POST" class="space-y-8">
                @csrf
                <input type="hidden" name="item_id" :value="itemId">
                <div class="grid grid-cols-2 gap-4">
                    <label class="relative cursor-pointer">
                        <input type="radio" name="type" value="in" class="peer sr-only" checked>
                        <div class="p-5 bg-slate-50 border-2 border-slate-100 rounded-2xl text-center font-black text-[10px] uppercase tracking-widest peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-600 transition">Stock In</div>
                    </label>
                    <label class="relative cursor-pointer">
                        <input type="radio" name="type" value="out" class="peer sr-only">
                        <div class="p-5 bg-slate-50 border-2 border-slate-100 rounded-2xl text-center font-black text-[10px] uppercase tracking-widest peer-checked:border-rose-600 peer-checked:bg-rose-50 peer-checked:text-rose-600 transition">Stock Out</div>
                    </label>
                </div>
                <input type="number" name="quantity" required min="1" placeholder="Quantity" class="w-full px-8 py-6 bg-slate-50 border border-slate-100 rounded-[1.5rem] font-black text-xl text-slate-900 outline-none">
                <button type="submit" class="w-full py-6 bg-slate-900 text-white text-[11px] font-black rounded-[1.5rem] uppercase tracking-[0.2em] shadow-xl">Confirm Transaction</button>
            </form>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Ambil data dari Laravel dengan aman
        const chartLabels = {!! json_encode($chartData->pluck('date')) !!};
        const dataIn = {!! json_encode($chartData->pluck('total_in')) !!};
        const dataOut = {!! json_encode($chartData->pluck('total_out')) !!};
        
        const distLabels = {!! json_encode($topItems->pluck('name')) !!};
        const distData = {!! json_encode($topItems->pluck('stock')) !!};

        // Render Trend Chart
        const trendCtx = document.getElementById('trendChart');
        if (trendCtx) {
            new Chart(trendCtx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: chartLabels.length ? chartLabels : ['No Data'],
                    datasets: [
                        { label: 'IN', data: dataIn, borderColor: '#2563eb', tension: 0.4, fill: true, backgroundColor: 'rgba(37, 99, 235, 0.05)' },
                        { label: 'OUT', data: dataOut, borderColor: '#e11d48', tension: 0.4, fill: true, backgroundColor: 'rgba(225, 29, 72, 0.05)' }
                    ]
                },
                options: { 
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true }, x: { grid: { display: false } } } 
                }
            });
        }

        // Render Distribution Chart
        const distCtx = document.getElementById('distChart');
        if (distCtx) {
            new Chart(distCtx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: distLabels,
                    datasets: [{
                        data: distData,
                        backgroundColor: ['#0f172a', '#2563eb', '#64748b', '#94a3b8', '#cbd5e1'],
                        borderWidth: 0
                    }]
                },
                options: { 
                    responsive: true,
                    plugins: { legend: { position: 'bottom' } },
                    cutout: '75%' 
                }
            });
        }
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Grafik Trend (Line Chart)
        const trendCtx = document.getElementById('trendChart').getContext('2d');
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartData->pluck('date')) !!},
                datasets: [
                    { 
                        label: 'IN', 
                        data: {!! json_encode($chartData->pluck('total_in')) !!}, 
                        borderColor: '#2563eb', 
                        tension: 0.4, 
                        fill: true, 
                        backgroundColor: 'rgba(37, 99, 235, 0.05)' 
                    },
                    { 
                        label: 'OUT', 
                        data: {!! json_encode($chartData->pluck('total_out')) !!}, 
                        borderColor: '#e11d48', 
                        tension: 0.4, 
                        fill: true, 
                        backgroundColor: 'rgba(225, 29, 72, 0.05)' 
                    }
                ]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true }, x: { grid: { display: false } } }
            }
        });

        // 2. Grafik Distribusi (Doughnut Chart)
        const distCtx = document.getElementById('distChart').getContext('2d');
        new Chart(distCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($topItems->pluck('name')) !!},
                datasets: [{
                    data: {!! json_encode($topItems->pluck('stock')) !!},
                    backgroundColor: ['#0f172a', '#2563eb', '#64748b', '#94a3b8', '#cbd5e1'],
                    borderWidth: 0
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                cutout: '80%',
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10, weight: 'bold' } } } }
            }
        });
    });
</script>
</body>
</html>