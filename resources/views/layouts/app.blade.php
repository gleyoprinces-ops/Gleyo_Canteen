<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canteen Inventory System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ time() }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
</head>

<body class="bg-gray-50 font-[Inter]"> 

    <div class="max-w-7xl mx-auto p-4 md:p-6">

        <header class="tile tile-header mb-8 bg-[#600000] text-white p-8 rounded-2xl shadow-xl flex flex-col md:flex-row justify-between items-center gap-6"> 
            <div>
                <h2 class="text-3xl font-black tracking-tighter uppercase leading-none">Canteen</h2>
                <small class="text-[10px] font-bold uppercase tracking-[0.2em] opacity-60">Inventory Management System</small>
            </div>
            
            <nav class="flex flex-wrap gap-2">
                <a href="{{ route('products.index') }}" 
                   class="px-5 py-2 rounded-xl text-xs font-bold uppercase tracking-widest transition-all {{ request()->routeIs('products.*') ? 'nav-btn-active' : 'text-white/80' }}">
                   Inventory
                </a>

                <a href="{{ route('suppliers.index') }}" 
                   class="px-5 py-2 rounded-xl text-xs font-bold uppercase tracking-widest transition-all {{ request()->routeIs('suppliers.*') ? 'nav-btn-active' : 'text-white/80' }}">
                   Suppliers
                </a>

                <a href="{{ route('stock.history') }}" 
                   class="px-5 py-2 rounded-xl text-xs font-bold uppercase tracking-widest transition-all {{ request()->routeIs('stock.history') ? 'nav-btn-active' : 'text-white/80' }}">
                   Logs
                </a>

                <a href="{{ route('sales.index') }}" 
                   class="px-5 py-2 rounded-xl text-xs font-bold uppercase tracking-widest transition-all {{ request()->routeIs('sales.*') ? 'nav-btn-active' : 'text-white/80' }}">
                   Sales
                </a>
            </nav>
        </header>
        
        @if(session('success') || session('error'))
        <div class="mb-6 p-4 rounded-xl border-l-4 shadow-sm animate-fade-in bg-white flex items-center justify-between" 
        style="border-color: {{ session('success') ? '#16a34a' : '#e11d48' }};">
        
        <div class="flex items-center gap-3">
            <span class="text-xl">{{ session('success') ? '✅' : '❌' }}</span>
            <strong class="text-sm font-bold uppercase tracking-tight" style="color: {{ session('success') ? '#16a34a' : '#e11d48' }};">
                {{ session('success') ?? session('error') }}
            </strong>
        </div>
        
        <button onclick="this.parentElement.remove()" class="text-gray-300 hover:text-gray-500 transition-colors">✕</button>
    </div>
    @endif
    
    <main class="animate-in fade-in duration-500">
        @yield('content')
    </main>
    
    <footer class="mt-20 pb-10 text-center">
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">
            Mini Canteen OS &bull; Project Submission 2026
        </p>
    </footer>
</div>
</body>
</html>