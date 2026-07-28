<div x-data="{ showTopTabs: true, lastScrollY: 0 }"
     @scroll.window="showTopTabs = (window.scrollY < 50 || window.scrollY < lastScrollY); lastScrollY = window.scrollY"
     class="space-y-4 md:space-y-6 relative pb-28 md:pb-0">

    <!-- Header Controls & Store Selector -->
    <div class="bg-white p-4 md:p-5 rounded-3xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 md:w-11 md:h-11 rounded-2xl bg-gradient-to-tr from-brand-purple-dark to-brand-purple text-white flex items-center justify-center shadow-lg shadow-brand-purple/20 shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-6 md:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
            </div>
            <div>
                <h2 class="text-xl md:text-2xl font-black text-slate-900 tracking-tight">Kasir Alqisma</h2>
                <p class="text-xs md:text-sm text-slate-600 font-semibold mt-0.5">Pilih barang & hitung belanjaan 🛒</p>
            </div>
        </div>

        @if(auth()->user()->isSupervisor() || auth()->user()->isSuperAdmin())
            <div class="w-full md:w-auto flex items-center gap-2 bg-slate-50 p-2 rounded-2xl border border-slate-200">
                <label for="store_select" class="text-xs font-extrabold text-slate-600 uppercase tracking-wider shrink-0 pl-1">Cabang:</label>
                <select id="store_select" wire:model.live="selectedStoreId"
                        class="w-full md:w-56 px-3 py-1.5 rounded-xl border border-slate-300 text-xs md:text-sm font-bold text-slate-800 focus:ring-2 focus:ring-brand-purple bg-white">
                    @foreach($stores as $store)
                        <option value="{{ $store->id }}">{{ $store->name }}</option>
                    @endforeach
                </select>
            </div>
        @else
            <div class="px-3.5 py-1.5 rounded-xl bg-brand-purple-light text-brand-purple-dark font-extrabold text-xs md:text-sm flex items-center gap-2 border border-brand-purple/20">
                <span class="w-2.5 h-2.5 rounded-full bg-brand-purple-dark animate-pulse"></span>
                <span>Cabang: {{ auth()->user()->store?->name }}</span>
            </div>
        @endif
    </div>

    <!-- Mobile View Tabs Switcher (Auto-hides when scrolling down) -->
    <div x-show="showTopTabs"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="-translate-y-4 opacity-0"
         x-transition:enter-end="translate-y-0 opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="translate-y-0 opacity-100"
         x-transition:leave-end="-translate-y-4 opacity-0"
         class="md:hidden flex bg-slate-200/70 p-1.5 rounded-2xl gap-2 shadow-inner sticky top-14 z-20 backdrop-blur-md">
        <button wire:click="$set('activeMobileTab', 'catalog')"
                class="flex-1 py-2.5 px-3 rounded-xl font-extrabold text-xs md:text-sm transition-all duration-200 flex items-center justify-center gap-2 {{ $activeMobileTab === 'catalog' ? 'bg-gradient-to-r from-brand-purple to-brand-purple-dark text-white shadow-md' : 'text-slate-700 hover:bg-slate-100' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
            </svg>
            <span>Katalog Produk</span>
        </button>

        <button wire:click="$set('activeMobileTab', 'cart')"
                class="flex-1 py-2.5 px-3 rounded-xl font-extrabold text-xs md:text-sm transition-all duration-200 flex items-center justify-center gap-2 relative {{ $activeMobileTab === 'cart' ? 'bg-gradient-to-r from-brand-purple to-brand-purple-dark text-white shadow-md' : 'text-slate-700 hover:bg-slate-100' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <span>Keranjang</span>
            @if(count($cart) > 0)
                <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-500 text-white shadow-sm animate-pulse">
                    {{ count($cart) }}
                </span>
            @endif
        </button>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-5 md:gap-6 items-start">

        <!-- Product Catalog Section -->
        <div class="md:col-span-7 lg:col-span-8 space-y-4 {{ $activeMobileTab === 'catalog' ? 'block' : 'hidden md:block' }}">
            <!-- Search Bar -->
            <div class="bg-white p-3.5 rounded-3xl border border-slate-200/80 shadow-sm">
                <div class="relative">
                    <input wire:model.live.debounce.200ms="search" type="text"
                           placeholder="Cari nama barang atau SKU..."
                           class="w-full pl-11 pr-4 py-2.5 md:py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-brand-purple text-slate-900 text-sm font-medium placeholder-slate-400 transition" />
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 md:gap-4 pb-24 md:pb-0">
                @forelse($products as $sp)
                    <div class="bg-white rounded-3xl border border-slate-200/90 p-3.5 flex flex-col justify-between shadow-sm hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 group relative">
                        <div class="space-y-1.5">
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-slate-100 text-slate-600 uppercase tracking-wider inline-block">
                                {{ $sp->product->category->name }}
                            </span>
                            <h3 class="font-extrabold text-slate-900 text-xs md:text-sm leading-snug group-hover:text-brand-purple-dark transition line-clamp-2">
                                {{ $sp->product->name }}
                            </h3>
                        </div>

                        <div class="mt-3 pt-2.5 border-t border-slate-100 space-y-2.5">
                            <div class="flex items-baseline justify-between">
                                <span class="font-black text-sm md:text-base text-slate-900">
                                    Rp {{ number_format($sp->selling_price, 0, ',', '.') }}
                                </span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $sp->stock <= $sp->min_stock ? 'bg-rose-100 text-rose-700 font-extrabold' : 'bg-emerald-100 text-emerald-800' }}">
                                    Stok {{ $sp->stock }}
                                </span>
                            </div>

                            <button wire:click="addToCart({{ $sp->id }})"
                                    @disabled($sp->stock <= 0)
                                    class="w-full py-2.5 px-3 rounded-2xl font-extrabold text-xs flex items-center justify-center gap-1.5 transition-all duration-150 active:scale-95 shadow-sm {{ $sp->stock > 0 ? 'bg-gradient-to-r from-brand-purple to-brand-purple-dark text-white hover:opacity-95 shadow-brand-purple/20' : 'bg-slate-100 text-slate-400 cursor-not-allowed' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                <span>Tambah</span>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center bg-white rounded-3xl border border-slate-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-12 w-12 text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                        <p class="text-sm font-extrabold text-slate-600">Tidak ada produk ditemukan di cabang ini.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Cart & Checkout Section -->
        <div class="md:col-span-5 lg:col-span-4 bg-white rounded-3xl border border-slate-200/90 shadow-sm p-4 md:p-5 sticky top-6 space-y-4 {{ $activeMobileTab === 'cart' ? 'block' : 'hidden md:block' }}">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-brand-purple-light text-brand-purple-dark flex items-center justify-center font-black text-sm shadow-sm">
                        {{ count($cart) }}
                    </div>
                    <h3 class="font-black text-slate-900 text-base md:text-lg tracking-tight">Keranjang Belanja</h3>
                </div>

                @if(count($cart) > 0)
                    <button wire:click="clearCart" class="text-xs font-bold text-rose-600 hover:text-rose-700 transition">
                        Kosongkan
                    </button>
                @endif
            </div>

            <!-- Cart Items List -->
            <div class="space-y-3 max-h-[380px] overflow-y-auto pr-1">
                @forelse($cart as $id => $item)
                    <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200/70 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h4 class="font-extrabold text-slate-900 text-sm leading-snug">{{ $item['name'] }}</h4>
                                <span class="text-xs text-slate-500 font-medium">
                                    Rp {{ number_format($item['price'], 0, ',', '.') }} / {{ $item['unit'] }}
                                </span>
                            </div>
                            <button wire:click="removeFromCart({{ $id }})" class="text-slate-400 hover:text-rose-600 p-1 transition shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>

                        <div class="flex items-center justify-between pt-2 border-t border-slate-200/60">
                            <!-- Quantity Counter -->
                            <div class="flex items-center gap-1.5 bg-white border border-slate-300 rounded-xl p-1 shadow-sm">
                                <button wire:click="updateQuantity({{ $id }}, {{ $item['quantity'] - 1 }})"
                                        class="w-7 h-7 rounded-lg bg-slate-100 text-slate-800 font-extrabold hover:bg-slate-200 flex items-center justify-center text-sm transition">
                                    -
                                </button>
                                <span class="w-7 text-center font-black text-sm text-slate-900">{{ $item['quantity'] }}</span>
                                <button wire:click="updateQuantity({{ $id }}, {{ $item['quantity'] + 1 }})"
                                        class="w-7 h-7 rounded-lg bg-slate-100 text-slate-800 font-extrabold hover:bg-slate-200 flex items-center justify-center text-sm transition">
                                    +
                                </button>
                            </div>

                            <div class="text-right">
                                <span class="text-[10px] text-slate-400 font-medium block">Subtotal</span>
                                <span class="font-black text-sm text-brand-purple-dark">
                                    Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center text-slate-400 space-y-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-9 w-9 opacity-50 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <p class="text-xs font-bold text-slate-500">Keranjang masih kosong.</p>
                        <p class="text-[11px] text-slate-400">Pilih "+ Tambah" pada produk di menu Katalog untuk memasukkan barang.</p>
                    </div>
                @endforelse
            </div>

            <!-- Checkout Form & Summary -->
            <div class="border-t border-slate-100 pt-3 space-y-3">
                <div class="flex items-center justify-between text-sm md:text-base">
                    <span class="font-extrabold text-slate-700">Total Pembayaran:</span>
                    <span class="font-black text-xl md:text-2xl text-slate-900">
                        Rp {{ number_format($this->total, 0, ',', '.') }}
                    </span>
                </div>

                @if(count($cart) > 0)
                    <div class="space-y-3 pt-1">
                        <div>
                            <label class="block text-xs font-extrabold text-slate-700 mb-1.5">Metode Pembayaran</label>
                            <div class="grid grid-cols-3 gap-2">
                                @foreach(['cash' => 'Tunai', 'qris' => 'QRIS', 'debit' => 'Debit'] as $key => $label)
                                    <button wire:click="$set('paymentMethod', '{{ $key }}')"
                                            class="py-2 rounded-xl text-xs font-extrabold border transition text-center {{ $paymentMethod === $key ? 'bg-brand-purple text-white border-brand-purple shadow-sm' : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        @if($paymentMethod === 'cash')
                            <div>
                                <label for="amountPaid" class="block text-xs font-extrabold text-slate-700 mb-1.5">Nominal Uang Diterima (Rp)</label>
                                <input wire:model.live="amountPaid" id="amountPaid" type="number" step="1000"
                                       class="w-full px-3.5 py-2.5 rounded-2xl border border-slate-300 font-black text-slate-900 focus:ring-2 focus:ring-brand-purple text-base"
                                       placeholder="0" />
                                @error('amountPaid')
                                    <p class="mt-1 text-xs text-rose-600 font-bold">{{ $message }}</p>
                                @enderror

                                @if($amountPaid >= $this->total && $this->total > 0)
                                    <div class="mt-2 text-xs md:text-sm font-black text-brand-green-dark bg-brand-green-light/60 p-2.5 rounded-xl border border-brand-green/40 flex justify-between">
                                        <span>Kembalian:</span>
                                        <span>Rp {{ number_format($amountPaid - $this->total, 0, ',', '.') }}</span>
                                    </div>
                                @endif
                            </div>
                        @endif

                        @error('cart')
                            <p class="text-xs text-rose-600 font-bold">{{ $message }}</p>
                        @enderror

                        <button wire:click="checkout"
                                class="w-full py-3.5 px-4 rounded-2xl bg-gradient-to-r from-brand-green-dark to-brand-green text-white font-black text-sm md:text-base shadow-lg shadow-brand-green/30 hover:shadow-brand-green/50 active:scale-[0.98] transition-all duration-200 flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Selesaikan Transaksi (Checkout)</span>
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Mobile Floating Quick Cart Banner (Maintained at bottom when cart has items) -->
    @if(count($cart) > 0)
        <div class="md:hidden fixed bottom-16 inset-x-3 z-30 bg-gradient-to-r from-slate-900 to-slate-800 text-white p-3 rounded-2xl shadow-xl flex items-center justify-between border border-slate-700/80">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-brand-purple text-white flex items-center justify-center font-black text-xs shadow-sm">
                    {{ count($cart) }}
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 font-medium block">Total Pembayaran</span>
                    <span class="font-black text-sm text-white">Rp {{ number_format($this->total, 0, ',', '.') }}</span>
                </div>
            </div>

            <button wire:click="$set('activeMobileTab', 'cart')"
                    class="py-2 px-3.5 bg-brand-green-dark hover:bg-brand-green text-white font-extrabold text-xs rounded-xl shadow-md flex items-center gap-1.5 active:scale-95 transition">
                <span>Buka Keranjang & Bayar</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>
        </div>
    @endif

    <!-- Success Receipt Modal -->
    @if($showSuccessModal && $lastTransaction)
        <div class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-sm w-full p-6 space-y-4 shadow-2xl border border-slate-100">
                <div class="text-center space-y-1">
                    <div class="w-14 h-14 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-black text-slate-900">Transaksi Berhasil!</h3>
                    <p class="text-xs text-slate-500 font-mono font-bold">{{ $lastTransaction['invoice'] }}</p>
                </div>

                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 text-xs space-y-2 font-mono">
                    <div class="flex justify-between text-slate-600">
                        <span>Cabang:</span>
                        <span class="font-bold text-slate-900">{{ $lastTransaction['store'] }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Kasir:</span>
                        <span class="font-bold text-slate-900">{{ $lastTransaction['cashier'] }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Waktu:</span>
                        <span class="text-slate-900">{{ $lastTransaction['date'] }}</span>
                    </div>
                    <div class="border-t border-dashed border-slate-300 pt-2 space-y-1">
                        @foreach($lastTransaction['items'] as $it)
                            <div class="flex justify-between">
                                <span>{{ $it['name'] }} (x{{ $it['quantity'] }})</span>
                                <span>Rp {{ number_format($it['subtotal'], 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="border-t border-slate-300 pt-2 font-black flex justify-between text-sm text-slate-900">
                        <span>Total:</span>
                        <span>Rp {{ number_format($lastTransaction['total'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Metode:</span>
                        <span class="uppercase font-bold text-slate-900">{{ $lastTransaction['payment_method'] }}</span>
                    </div>
                    @if($lastTransaction['payment_method'] === 'cash')
                        <div class="flex justify-between text-slate-600">
                            <span>Bayar:</span>
                            <span>Rp {{ number_format($lastTransaction['paid'], 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-emerald-700 font-extrabold">
                            <span>Kembalian:</span>
                            <span>Rp {{ number_format($lastTransaction['change'], 0, ',', '.') }}</span>
                        </div>
                    @endif
                </div>

                <button wire:click="$set('showSuccessModal', false)"
                        class="w-full py-3.5 rounded-2xl bg-slate-900 text-white font-extrabold text-sm shadow-md hover:bg-slate-800 transition">
                    Tutup & Transaksi Baru
                </button>
            </div>
        </div>
    @endif
</div>
