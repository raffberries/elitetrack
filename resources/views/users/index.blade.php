<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EliteTrack | User Management</title>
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
<body class="bg-white text-slate-900 antialiased bg-dot" x-data="{ openAddUser: false }">

    <div class="max-w-7xl mx-auto min-h-screen flex flex-col pb-20">
        @include('layouts.navigation')

        <main class="flex-1 py-16 px-8 md:px-12">
            <header class="mb-16 flex justify-between items-end">
                <div>
                    <h2 class="text-5xl font-[900] tracking-tighter uppercase leading-none text-slate-900">USER <span class="text-blue-600 italic">CONTROL</span></h2>
                    <p class="mt-4 text-[11px] font-black uppercase tracking-[0.3em] text-slate-400">Authorized Personnel Management</p>
                </div>
                <button @click="openAddUser = true" class="px-8 py-4 bg-blue-600 text-white text-[11px] font-black rounded-2xl uppercase tracking-[0.2em] shadow-lg shadow-blue-200 hover:bg-slate-900 transition-all">
                    Register New User
                </button>
            </header>

            <div class="bg-white border border-slate-100 rounded-[3rem] shadow-2xl overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="px-10 py-8 text-[10px] font-black text-slate-400 uppercase tracking-widest">Full Name</th>
                            <th class="px-10 py-8 text-[10px] font-black text-slate-400 uppercase tracking-widest">Email Address</th>
                            <th class="px-10 py-8 text-[10px] font-black text-slate-400 uppercase tracking-widest">Access Level</th>
                            <th class="px-10 py-8 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($users as $user)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-10 py-8 font-[900] text-slate-900 uppercase italic">{{ $user->name }}</td>
                            <td class="px-10 py-8 font-bold text-slate-500">{{ $user->email }}</td>
                            <td class="px-10 py-8">
                                <span class="px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-tighter 
                                    {{ $user->role === 'super_admin' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-500' }}">
                                    {{ str_replace('_', ' ', $user->role) }}
                                </span>
                            </td>
                            <td class="px-10 py-8 text-right">
                                @if($user->id !== Auth::id())
                                <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Revoke access for this user?')">
                                    @csrf @method('DELETE')
                                    <button class="text-rose-500 hover:text-rose-700 transition"><i class="fas fa-user-minus"></i></button>
                                </form>
                                @else
                                <span class="text-[9px] font-black text-slate-300 uppercase tracking-widest italic">Current User</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <div x-show="openAddUser" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-6 bg-slate-900/40 backdrop-blur-md">
        <div @click.away="openAddUser = false" class="bg-white w-full max-w-md rounded-[3rem] p-12 shadow-2xl">
            <h3 class="text-2xl font-[900] text-slate-900 uppercase text-center mb-10">AUTHORIZE <span class="text-blue-600 italic">PERSONNEL</span></h3>
            <form action="{{ route('users.store') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-2">Full Name</label>
                    <input type="text" name="name" required class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold outline-none focus:ring-2 focus:ring-blue-600 transition">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-2">Email</label>
                    <input type="email" name="email" required class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold outline-none focus:ring-2 focus:ring-blue-600 transition">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-2">Role Access</label>
                    <select name="role" class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl font-black text-[10px] uppercase tracking-widest outline-none focus:ring-2 focus:ring-blue-600 transition">
                        <option value="inventory_clerk">Inventory Clerk</option>
                        <option value="warehouse_manager">Warehouse Manager</option>
                        <option value="super_admin">Super Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-2">Initial Password</label>
                    <input type="password" name="password" required class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold outline-none focus:ring-2 focus:ring-blue-600 transition">
                </div>
                <button type="submit" class="w-full py-5 bg-slate-900 text-white text-[11px] font-black rounded-2xl uppercase tracking-widest shadow-xl hover:bg-blue-600 transition">Create Account</button>
            </form>
        </div>
    </div>
</body>
</html>