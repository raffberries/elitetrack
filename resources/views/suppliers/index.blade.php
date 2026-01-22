<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EliteTrack | Suppliers</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap');
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-dot { background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 30px 30px; }
    </style>
</head>
<body class="bg-white text-slate-900 antialiased bg-dot" x-data="{ openAddSupplier: false }">

    <div class="max-w-7xl mx-auto min-h-screen flex flex-col pb-20">
        @include('layouts.navigation')

        <main class="flex-1 py-16 px-8 md:px-12">
            <header class="mb-16 flex justify-between items-end">
                <div>
                    <h2 class="text-5xl font-[900] tracking-tighter uppercase leading-none text-slate-900">SUPPLIER <span class="text-blue-600 italic">DIRECTORY</span></h2>
                    <p class="mt-4 text-[11px] font-black uppercase tracking-[0.3em] text-slate-400">Vendor & Supply Chain Management</p>
                </div>
                <button @click="openAddSupplier = true" class="px-8 py-4 bg-blue-600 text-white text-[11px] font-black rounded-2xl uppercase tracking-[0.2em] shadow-lg shadow-blue-200 hover:bg-slate-900 transition-all">
                    Register New Supplier
                </button>
            </header>

            <div class="bg-white border border-slate-100 rounded-[3rem] shadow-2xl overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="px-10 py-8 text-[10px] font-black text-slate-400 uppercase tracking-widest">Company Name</th>
                            <th class="px-10 py-8 text-[10px] font-black text-slate-400 uppercase tracking-widest">Contact Info</th>
                            <th class="px-10 py-8 text-[10px] font-black text-slate-400 uppercase tracking-widest">Address</th>
                            <th class="px-10 py-8 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($suppliers as $supplier)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-10 py-8">
                                <span class="font-[900] text-slate-900 uppercase text-lg block leading-none mb-1">{{ $supplier->name }}</span>
                                <span class="text-[9px] font-bold text-blue-600 uppercase tracking-widest italic">Verified Vendor</span>
                            </td>
                            <td class="px-10 py-8">
                                <p class="text-[11px] font-bold text-slate-700 mb-1"><i class="fas fa-envelope mr-2 opacity-50"></i>{{ $supplier->email }}</p>
                                <p class="text-[11px] font-bold text-slate-700"><i class="fas fa-phone mr-2 opacity-50"></i>{{ $supplier->phone }}</p>
                            </td>
                            <td class="px-10 py-8">
                                <p class="text-[10px] font-bold text-slate-400 uppercase italic max-w-xs">{{ $supplier->address }}</p>
                            </td>
                            <td class="px-10 py-8 text-right">
                                <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" onsubmit="return confirm('Remove this supplier from directory?')">
                                    @csrf @method('DELETE')
                                    <button class="text-rose-500 hover:text-rose-700 transition"><i class="fas fa-trash-alt"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <div x-show="openAddSupplier" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-6 bg-slate-900/40 backdrop-blur-md">
        <div @click.away="openAddSupplier = false" class="bg-white w-full max-w-lg rounded-[3rem] p-12 shadow-2xl">
            <h3 class="text-2xl font-[900] text-slate-900 uppercase text-center mb-10">VENDOR <span class="text-blue-600 italic">REGISTRATION</span></h3>
            <form action="{{ route('suppliers.store') }}" method="POST" class="space-y-5">
                @csrf
                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-2">Company Name</label>
                        <input type="text" name="name" required class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold outline-none focus:ring-2 focus:ring-blue-600 transition">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-2">Phone Number</label>
                        <input type="text" name="phone" required class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold outline-none focus:ring-2 focus:ring-blue-600 transition">
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-2">Email Address</label>
                    <input type="email" name="email" required class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold outline-none focus:ring-2 focus:ring-blue-600 transition">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-2">Office Address</label>
                    <textarea name="address" required rows="3" class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold outline-none focus:ring-2 focus:ring-blue-600 transition"></textarea>
                </div>
                <button type="submit" class="w-full py-5 bg-slate-900 text-white text-[11px] font-black rounded-2xl uppercase tracking-widest shadow-xl hover:bg-blue-600 transition mt-4">Confirm Partner</button>
            </form>
        </div>
    </div>
</body>
</html>