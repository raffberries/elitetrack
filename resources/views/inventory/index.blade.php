@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
    <div>
        <h1 class="text-3xl font-black text-slate-800">Operational Overview</h1>
        <p class="text-slate-500">Monitoring suku cadang dan mutasi stok secara real-time.</p>
    </div>
    <div class="flex gap-2">
        <button class="px-5 py-2.5 bg-white border border-slate-200 text-slate-700 rounded-xl font-bold shadow-sm hover:bg-slate-50 transition">Export Report</button>
        <button class="px-5 py-2.5 bg-slate-900 text-white rounded-xl font-bold shadow-lg shadow-slate-200 hover:bg-slate-800 transition">Add New Item</button>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 hover:shadow-md transition duration-300">
        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-4">
            <i class="fas fa-cube text-xl"></i>
        </div>
        <p class="text-slate-500 font-bold text-xs uppercase tracking-widest">Total Suku Cadang</p>
        <h3 class="text-3xl font-black text-slate-800 mt-1">{{ $items->count() }}</h3>
    </div>
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 hover:shadow-md transition duration-300">
        <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center mb-4">
            <i class="fas fa-temperature-high text-xl"></i>
        </div>
        <p class="text-slate-500 font-bold text-xs uppercase tracking-widest">Kondisi Kritis</p>
        <h3 class="text-3xl font-black text-rose-600 mt-1">{{ $lowStockItems->count() }}</h3>
    </div>
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 hover:shadow-md transition duration-300">
        <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center mb-4">
            <i class="fas fa-truck-loading text-xl"></i>
        </div>
        <p class="text-slate-500 font-bold text-xs uppercase tracking-widest">In-Transit</p>
        <h3 class="text-3xl font-black text-slate-800 mt-1">12</h3>
    </div>
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 hover:shadow-md transition duration-300">
        <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-4">
            <i class="fas fa-check-double text-xl"></i>
        </div>
        <p class="text-slate-500 font-bold text-xs uppercase tracking-widest">Data Health</p>
        <h3 class="text-3xl font-black text-emerald-600 mt-1">100%</h3>
    </div>
</div>

<div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50">
                    <th class="px-8 py-5 text-slate-400 text-[10px] font-black uppercase tracking-[0.2em]">Part Details</th>
                    <th class="px-8 py-5 text-slate-400 text-[10px] font-black uppercase tracking-[0.2em]">Category</th>
                    <th class="px-8 py-5 text-slate-400 text-[10px] font-black uppercase tracking-[0.2em]">Inventory Status</th>
                    <th class="px-8 py-5 text-slate-400 text-[10px] font-black uppercase tracking-[0.2em] text-center">Manage</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($items as $item)
                <tr class="group hover:bg-slate-50/80 transition duration-150">
                    <td class="px-8 py-6">
                        <div class="flex flex-col">
                            <span class="text-slate-400 text-[10px] font-bold mb-0.5 tracking-tight uppercase">{{ $item->part_number }}</span>
                            <span class="text-slate-800 font-extrabold text-base">{{ $item->name }}</span>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <span class="px-3 py-1 bg-slate-100 text-slate-600 text-[10px] font-black rounded-full uppercase">{{ $item->category->name }}</span>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-4">
                            <div class="text-2xl font-black {{ $item->stock <= $item->min_stock ? 'text-rose-500' : 'text-slate-800' }}">
                                {{ $item->stock }} <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">{{ $item->unit }}</span>
                            </div>
                            @if($item->stock <= $item->min_stock)
                                <span class="flex h-2 w-2 rounded-full bg-rose-500 animate-ping"></span>
                            @endif
                        </div>
                    </td>
                    <td class="px-8 py-6 text-center">
                        <div class="flex justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                            <button @click="openModal = true; selectedItem = {{ $item }}; type = 'in'" class="h-10 w-10 flex items-center justify-center bg-blue-50 text-blue-600 rounded-xl hover:bg-blue-600 hover:text-white transition shadow-sm"><i class="fas fa-plus text-xs"></i></button>
                            <button @click="openModal = true; selectedItem = {{ $item }}; type = 'out'" class="h-10 w-10 flex items-center justify-center bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-600 hover:text-white transition shadow-sm"><i class="fas fa-minus text-xs"></i></button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('modals')
<div x-show="openModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm" x-cloak>
    <div class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl p-10 transform transition-all" @click.away="openModal = false">
        <h2 class="text-2xl font-black text-slate-800 mb-6 flex items-center gap-3">
            <span :class="type == 'in' ? 'bg-blue-100 text-blue-600' : 'bg-rose-100 text-rose-600'" class="h-10 w-10 flex items-center justify-center rounded-2xl">
                <i :class="type == 'in' ? 'fa-plus' : 'fa-minus'" class="fas"></i>
            </span>
            Stock <span x-text="type == 'in' ? 'Entry' : 'Removal'"></span>
        </h2>
        
        <form action="{{ route('inventory.mutation') }}" method="POST" class="space-y-5">
            @csrf
            <input type="hidden" name="item_id" :value="selectedItem.id">
            <input type="hidden" name="type" :value="type">

            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2 p-4 bg-slate-50 rounded-2xl border border-slate-100">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Target Item</p>
                    <p class="text-slate-800 font-bold" x-text="selectedItem.name"></p>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-2">Quantity</label>
                    <input type="number" name="quantity" required class="w-full px-5 py-3 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none font-bold">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-2">Ref. No</label>
                    <input type="text" name="reference" placeholder="INV-001" class="w-full px-5 py-3 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none font-bold">
                </div>
            </div>

            <div class="flex gap-3 mt-8">
                <button type="button" @click="openModal = false" class="flex-1 py-4 text-slate-500 font-bold hover:bg-slate-50 rounded-2xl transition">Cancel</button>
                <button type="submit" :class="type == 'in' ? 'bg-blue-600' : 'bg-rose-600'" class="flex-[2] py-4 text-white font-black rounded-2xl shadow-lg transition hover:brightness-110 uppercase tracking-widest text-xs">Execute Update</button>
            </div>
        </form>
    </div>
</div>
@endpush
@endsection