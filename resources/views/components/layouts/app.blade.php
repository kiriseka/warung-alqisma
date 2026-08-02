<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="bg-slate-100 min-h-screen">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Al-Qisma POS' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="text-slate-800 antialiased font-sans flex flex-col md:flex-row bg-slate-100 min-h-screen">
    @auth
        <!-- Desktop Left Sidebar (Visible md and above) -->
        <aside class="hidden md:flex flex-col w-64 bg-white border-r border-slate-200 min-h-screen fixed inset-y-0 left-0 z-30 shadow-sm">
            <!-- Sidebar Header -->
            <div class="h-16 px-6 flex items-center justify-between border-b border-slate-100 bg-gradient-to-r from-slate-900 to-slate-800 text-white">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-brand-purple-dark to-brand-purple flex items-center justify-center text-white shadow-md shadow-brand-purple/40">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="font-extrabold text-base tracking-tight leading-none text-white">Al-Qisma</h1>
                        <span class="text-[10px] text-slate-400 font-medium">POS & Inventory System</span>
                    </div>
                </div>
            </div>

            <!-- Active Store Banner (Desktop) -->
            <div class="p-4 border-b border-slate-100 bg-slate-50">
                <div class="text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Cabang Toko</div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-brand-green-dark animate-pulse"></span>
                    <span class="font-bold text-slate-800 text-sm">
                        {{ auth()->user()->store ? auth()->user()->store->name : (auth()->user()->isSupervisor() ? 'Multi-Cabang (Supervisor)' : 'Semua Cabang (Super Admin)') }}
                    </span>
                </div>
            </div>

            <!-- Sidebar Navigation Links -->
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <!-- POS Cashier Module -->
                <a href="{{ route('pos') }}" wire:navigate
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-sm transition-all duration-150 {{ request()->routeIs('pos') ? 'bg-brand-purple text-white shadow-md shadow-brand-purple/30' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    <span>Kasir POS</span>
                </a>

                <!-- Inventory Module -->
                <a href="{{ route('inventory.store-products') }}" wire:navigate
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-sm transition-all duration-150 {{ request()->routeIs('inventory.*') ? 'bg-brand-purple text-white shadow-md shadow-brand-purple/30' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    <span>Stok Cabang</span>
                </a>

                <!-- Buying Module -->
                <a href="{{ route('buying.index') }}" wire:navigate
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-sm transition-all duration-150 {{ request()->routeIs('buying.*') ? 'bg-brand-purple text-white shadow-md shadow-brand-purple/30' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <span>Tambah Pembelian</span>
                </a>

                <!-- Stock Transfer Module -->
                <a href="{{ route('transfers.index') }}" wire:navigate
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-sm transition-all duration-150 {{ request()->routeIs('transfers.*') ? 'bg-brand-purple text-white shadow-md shadow-brand-purple/30' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                    <span>Transfer Stok</span>
                </a>

                @if(auth()->user()->isSuperAdmin() || auth()->user()->isSupervisor())
                    <!-- Reports Module -->
                    <a href="{{ route('reports') }}" wire:navigate
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-sm transition-all duration-150 {{ request()->routeIs('reports') ? 'bg-brand-purple text-white shadow-md shadow-brand-purple/30' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span>Laporan Penjualan</span>
                    </a>
                @endif

                @if(auth()->user()->isSuperAdmin())
                    <!-- Master Data Group -->
                    <div class="pt-4 pb-1 px-3 text-xs font-semibold text-slate-600 uppercase tracking-wider">
                        Master Data
                    </div>

                    <a href="{{ route('master.stores') }}" wire:navigate
                       class="flex items-center gap-3 px-3.5 py-2 rounded-xl font-medium text-sm transition-all duration-150 {{ request()->routeIs('master.stores') ? 'bg-brand-purple/15 text-brand-purple-dark font-bold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h5m0 0v-5a2 2 0 012-2h2a2 2 0 012 2v5" />
                        </svg>
                        <span>Cabang Toko</span>
                    </a>

                    <a href="{{ route('master.users') }}" wire:navigate
                       class="flex items-center gap-3 px-3.5 py-2 rounded-xl font-medium text-sm transition-all duration-150 {{ request()->routeIs('master.users') ? 'bg-brand-purple/15 text-brand-purple-dark font-bold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>Pengguna & Role</span>
                    </a>

                    <a href="{{ route('master.suppliers') }}" wire:navigate
                       class="flex items-center gap-3 px-3.5 py-2 rounded-xl font-medium text-sm transition-all duration-150 {{ request()->routeIs('master.suppliers') ? 'bg-brand-purple/15 text-brand-purple-dark font-bold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>Supplier</span>
                    </a>

                    <a href="{{ route('master.categories') }}" wire:navigate
                       class="flex items-center gap-3 px-3.5 py-2 rounded-xl font-medium text-sm transition-all duration-150 {{ request()->routeIs('master.categories') ? 'bg-brand-purple/15 text-brand-purple-dark font-bold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 11h.01M7 15h.01M11 7h8M11 11h8M11 15h8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>Kategori Produk</span>
                    </a>

                    <a href="{{ route('master.products') }}" wire:navigate
                       class="flex items-center gap-3 px-3.5 py-2 rounded-xl font-medium text-sm transition-all duration-150 {{ request()->routeIs('master.products') ? 'bg-brand-purple/15 text-brand-purple-dark font-bold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                        </svg>
                        <span>Katalog Produk</span>
                    </a>
                @endif
            </nav>

            <!-- User Profile Footer -->
            <div class="p-4 border-t border-slate-100 flex items-center justify-between bg-slate-50">
                <div class="flex items-center gap-3 truncate">
                    <div class="w-9 h-9 rounded-full bg-brand-purple-dark text-white flex items-center justify-center font-bold text-sm shadow-sm">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="truncate">
                        <div class="font-bold text-slate-800 text-sm truncate">{{ auth()->user()->name }}</div>
                        <div class="text-[11px] text-slate-500 font-medium capitalize">{{ auth()->user()->role }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar" class="p-2 rounded-lg text-slate-600 hover:bg-rose-50 hover:text-rose-600 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Mobile Top Header Bar (Visible on mobile screens) -->
        <header class="md:hidden sticky top-0 z-30 bg-slate-900 text-white px-4 py-3 flex items-center justify-between shadow-md">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-brand-purple flex items-center justify-center text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div>
                    <span class="font-bold text-sm leading-none block">Al-Qisma</span>
                    <span class="text-[10px] text-slate-300 font-medium">
                        {{ auth()->user()->store ? auth()->user()->store->name : (auth()->user()->isSupervisor() ? 'Supervisor' : 'Super Admin') }}
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-brand-green text-slate-900 capitalize">
                    {{ auth()->user()->role }}
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="p-1.5 rounded-lg text-slate-300 hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 md:ml-64 pb-52 md:pb-12 p-3.5 md:p-8 min-h-screen">
            {{ $slot }}
        </main>

        <!-- Mobile Bottom Navigation Bar (Visible only on mobile screens) -->
        <nav class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-md border-t border-slate-200 px-2 py-2 flex items-center justify-around shadow-[0_-4px_20px_rgba(0,0,0,0.08)]">
            <!-- POS Nav -->
            <a href="{{ route('pos') }}" wire:navigate
               class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-xl text-xs font-semibold transition {{ request()->routeIs('pos') ? 'text-brand-purple-dark' : 'text-slate-600' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                <span>POS</span>
            </a>

            <!-- Inventory Nav -->
            <a href="{{ route('inventory.store-products') }}" wire:navigate
               class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-xl text-xs font-semibold transition {{ request()->routeIs('inventory.*') ? 'text-brand-purple-dark' : 'text-slate-600' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                <span>Stok</span>
            </a>

            <!-- Buying Nav (Mobile Quick Create) -->
            <a href="{{ route('buying.index') }}" wire:navigate
               class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-xl text-xs font-bold transition {{ request()->routeIs('buying.*') ? 'text-brand-purple-dark' : 'text-slate-600' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>+ Beli</span>
            </a>

            <!-- Transfer Nav (Mobile) -->
            <a href="{{ route('transfers.index') }}" wire:navigate
               class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-xl text-xs font-semibold transition {{ request()->routeIs('transfers.*') ? 'text-brand-purple-dark' : 'text-slate-600' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                </svg>
                <span>Transfer</span>
            </a>

            @if(auth()->user()->isSuperAdmin() || auth()->user()->isSupervisor())
                <!-- Reports Nav -->
                <a href="{{ route('reports') }}" wire:navigate
                   class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-xl text-xs font-semibold transition {{ request()->routeIs('reports') ? 'text-brand-purple-dark' : 'text-slate-600' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span>Laporan</span>
                </a>
            @endif

            @if(auth()->user()->isSuperAdmin())
                <!-- Master Nav (Super Admin) -->
                <a href="{{ route('master.stores') }}" wire:navigate
                   class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-xl text-xs font-semibold transition {{ request()->routeIs('master.*') ? 'text-brand-purple-dark' : 'text-slate-600' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <span>Master</span>
                </a>
            @endif
        </nav>
    @endauth
</body>
</html>
