<nav class="py-10 flex justify-between items-center border-b border-slate-100 bg-white px-8 md:px-12">
    <div class="flex items-center gap-10">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-200">
                <i class="fas fa-layer-group text-white text-[11px]"></i>
            </div>
            <span class="text-2xl font-[900] tracking-tighter uppercase italic text-slate-900">ELITE<span class="text-blue-600">TRACK</span></span>
        </div>

        <div class="hidden lg:flex items-center gap-8 ml-4">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-slate-400' }} text-[10px] font-black uppercase tracking-widest hover:text-blue-600 transition">
                Dashboard
            </a>

            @if(Auth::user()->role === 'super_admin')
            <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'text-blue-600' : 'text-slate-400' }} text-[10px] font-black uppercase tracking-widest hover:text-blue-600 transition">
                Users
            </a>
            <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'text-blue-600' : 'text-slate-400' }} text-[10px] font-black uppercase tracking-widest hover:text-blue-600 transition">
                Categories
            </a>
            <a href="{{ route('suppliers.index') }}" class="{{ request()->routeIs('suppliers.*') ? 'text-blue-600' : 'text-slate-400' }} text-[10px] font-black uppercase tracking-widest hover:text-blue-600 transition">
                Suppliers
            </a>
            <a href="{{ route('inventory.audit-trail') }}" class="{{ request()->routeIs('inventory.audit-trail') ? 'text-blue-600' : 'text-slate-400' }} text-[10px] font-black uppercase tracking-widest hover:text-blue-600 transition">
                Audit Trail
            </a>
            @endif
        </div>
    </div>

    <div class="flex items-center gap-6">
        <div class="hidden lg:flex items-center gap-8">
            <button @click="openAdd = true" class="text-[11px] font-[900] uppercase tracking-widest text-slate-900 flex items-center gap-2 hover:text-blue-600 transition border-none bg-transparent cursor-pointer">
                <i class="fas fa-plus-circle"></i> Add Asset
            </button>
            <a href="{{ route('inventory.export-pdf') }}" 
               class="px-6 py-3 bg-slate-900 text-white text-[10px] font-black rounded-2xl uppercase tracking-widest hover:bg-blue-600 transition shadow-lg no-underline">
               Export Report (PDF)
            </a>
        </div>
        
        <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" 
            class="px-6 py-2.5 bg-rose-600 text-white text-[10px] font-black rounded-full hover:bg-rose-700 transition-all uppercase tracking-widest cursor-pointer border-none shadow-lg shadow-rose-100">
        Sign Out
    </button>
</form>
    </div>
</nav>