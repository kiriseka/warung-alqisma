<div class="space-y-6">
    <!-- Tab & Main Navigation Switcher -->
    <div class="bg-white p-2 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-2">
        <button wire:click="$set('tab', 'sales')"
                class="flex-1 py-3 px-4 rounded-xl font-extrabold text-xs md:text-sm transition flex items-center justify-center gap-2 {{ $tab === 'sales' ? 'bg-brand-purple text-white shadow-md shadow-brand-purple/20' : 'text-slate-600 hover:bg-slate-100' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            <span>Penjualan & Profit</span>
        </button>

        <button wire:click="$set('tab', 'buying')"
                class="flex-1 py-3 px-4 rounded-xl font-extrabold text-xs md:text-sm transition flex items-center justify-center gap-2 {{ $tab === 'buying' ? 'bg-brand-purple text-white shadow-md shadow-brand-purple/20' : 'text-slate-600 hover:bg-slate-100' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
            <span>Riwayat Pembelian (Kulakan)</span>
        </button>
    </div>

    <!-- Header & Filter Controls -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm space-y-4">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                    @if($tab === 'sales')
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-brand-purple-dark" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Laporan Penjualan & Analisis Laba Rugi
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-brand-purple-dark" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        Riwayat & Transaksi Pembelian Stok
                    @endif
                </h2>
                <p class="text-xs text-slate-500 font-medium">
                    @if($tab === 'sales')
                        Laporan omset harian, bulanan, estimasi keuntungan, dan mutasi stok per cabang
                    @else
                        Rekapitulasi faktur belanja kulakan pasokan barang dari supplier
                    @endif
                </p>
            </div>

            <!-- Filter Controls -->
            <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
                @if($tab === 'buying')
                    <a href="{{ route('buying.index') }}" wire:navigate
                       class="py-2.5 px-4 rounded-xl bg-brand-purple hover:bg-brand-purple-dark text-white font-extrabold text-xs shadow-md shadow-brand-purple/20 transition flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        <span>+ Input Pembelian Baru</span>
                    </a>
                @endif

                <select wire:model.live="selectedStoreId" class="px-3 py-2 rounded-xl border border-slate-300 font-bold text-slate-800 text-xs focus:ring-2 focus:ring-brand-purple">
                    <option value="all">Semua Cabang Toko</option>
                    @foreach($stores as $st)
                        <option value="{{ $st->id }}">{{ $st->name }}</option>
                    @endforeach
                </select>

                <select wire:model.live="period" class="px-3 py-2 rounded-xl border border-slate-300 font-bold text-slate-800 text-xs focus:ring-2 focus:ring-brand-purple">
                    <option value="all">Semua Periode (Semua Faktur)</option>
                    <option value="today">Hari Ini</option>
                    <option value="this_month">Bulan Ini</option>
                    <option value="custom">Kustom Tanggal</option>
                </select>
            </div>
        </div>

        @if($period === 'custom')
            <div class="flex items-center gap-3 pt-2 border-t border-slate-100 text-xs">
                <div>
                    <label for="startDateInput" class="font-bold text-slate-600 mr-1">Dari:</label>
                    <input id="startDateInput" wire:model.live="startDate" type="date" class="px-2.5 py-1.5 rounded-lg border border-slate-300 font-medium" />
                </div>
                <div>
                    <label for="endDateInput" class="font-bold text-slate-600 mr-1">Sampai:</label>
                    <input id="endDateInput" wire:model.live="endDate" type="date" class="px-2.5 py-1.5 rounded-lg border border-slate-300 font-medium" />
                </div>
            </div>
        @endif
    </div>

    @if($tab === 'sales')
        <!-- SALES REPORT SECTION -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-gradient-to-tr from-brand-purple-dark to-brand-purple p-4 rounded-2xl text-white shadow-md shadow-brand-purple/20 space-y-1">
                <span class="text-[11px] font-bold text-white/80 uppercase tracking-wider block">Total Penjualan (Omset)</span>
                <div class="text-xl md:text-2xl font-black">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </div>
                <div class="text-[11px] text-white/70 font-medium">Hasil transaksi bersih</div>
            </div>

            <div class="bg-gradient-to-tr from-brand-green-dark to-brand-green p-4 rounded-2xl text-slate-900 shadow-md shadow-brand-green/20 space-y-1">
                <span class="text-[11px] font-extrabold text-slate-800/80 uppercase tracking-wider block">Estimasi Keuntungan</span>
                <div class="text-xl md:text-2xl font-black">
                    Rp {{ number_format($totalProfit, 0, ',', '.') }}
                </div>
                <div class="text-[11px] text-slate-800/70 font-bold">Laba kotor margin produk</div>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm space-y-1">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Jumlah Transaksi</span>
                <div class="text-xl md:text-2xl font-black text-slate-800">
                    {{ number_format($totalTransactionsCount, 0, ',', '.') }} Struk
                </div>
                <div class="text-[11px] text-slate-400 font-medium">Total checkout kasir</div>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm space-y-1">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Produk Terjual</span>
                <div class="text-xl md:text-2xl font-black text-slate-800">
                    {{ number_format($totalItemsSold, 0, ',', '.') }} Pcs
                </div>
                <div class="text-[11px] text-slate-400 font-medium">Total unit keluar</div>
            </div>
        </div>

        <!-- Sales Transactions Table Section -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 space-y-4">
            <h3 class="font-extrabold text-slate-800 text-base">Riwayat Transaksi Penjualan</h3>

            <!-- Mobile View -->
            <div class="md:hidden space-y-3">
                @forelse($transactions as $tx)
                    <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="font-mono font-bold text-xs text-brand-purple-dark">{{ $tx->invoice_number }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-200 text-slate-700">
                                {{ $tx->payment_method }}
                            </span>
                        </div>
                        <div class="flex justify-between items-baseline">
                            <div class="text-xs font-bold text-slate-800">{{ $tx->store->name }}</div>
                            <div class="text-sm font-black text-slate-900">Rp {{ number_format($tx->total_amount, 0, ',', '.') }}</div>
                        </div>
                        <div class="flex justify-between text-[11px] text-slate-500 pt-1 border-t border-slate-200/60">
                            <span>Kasir: {{ $tx->user->name }}</span>
                            <span>{{ $tx->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <button wire:click="viewTransactionDetail({{ $tx->id }})"
                                class="w-full py-1.5 bg-white border border-slate-300 rounded-lg text-xs font-bold text-slate-700 hover:bg-slate-100">
                            Lihat Detail Items
                        </button>
                    </div>
                @empty
                    <div class="py-6 text-center text-slate-500 text-xs font-semibold">Tidak ada transaksi ditemukan.</div>
                @endforelse
            </div>

            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600 font-bold text-xs uppercase border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">No. Faktur</th>
                            <th class="px-4 py-3">Cabang Toko</th>
                            <th class="px-4 py-3">Kasir</th>
                            <th class="px-4 py-3 text-center">Metode</th>
                            <th class="px-4 py-3 text-right">Total Transaksi</th>
                            <th class="px-4 py-3 text-center">Waktu</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($transactions as $tx)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-4 py-3 font-mono font-bold text-slate-700 text-xs">{{ $tx->invoice_number }}</td>
                                <td class="px-4 py-3 font-bold text-slate-900">{{ $tx->store->name }}</td>
                                <td class="px-4 py-3 font-medium text-slate-600">{{ $tx->user->name }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase bg-slate-100 text-slate-700">
                                        {{ $tx->payment_method }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right font-black text-slate-900">
                                    Rp {{ number_format($tx->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-center text-xs text-slate-500 font-mono">
                                    {{ $tx->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button wire:click="viewTransactionDetail({{ $tx->id }})" class="px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs rounded-lg">
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-slate-500 font-medium">Tidak ada transaksi ditemukan pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <!-- BUYING HISTORY SECTION -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-gradient-to-tr from-slate-900 to-slate-800 p-4 rounded-2xl text-white shadow-md space-y-1">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Pengeluaran Kulakan</span>
                <div class="text-xl md:text-2xl font-black text-brand-green">
                    Rp {{ number_format($totalBuyingSpending, 0, ',', '.') }}
                </div>
                <div class="text-[11px] text-slate-400 font-medium">Pengeluaran belanja pasokan</div>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm space-y-1">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Jumlah Faktur Pembelian</span>
                <div class="text-xl md:text-2xl font-black text-slate-800">
                    {{ number_format($totalBuyingTransactionsCount, 0, ',', '.') }} Faktur
                </div>
                <div class="text-[11px] text-slate-400 font-medium">Total transaksi dari supplier</div>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm space-y-1">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Total Items Belanja</span>
                <div class="text-xl md:text-2xl font-black text-slate-800">
                    {{ number_format($totalBuyingItemsCount, 0, ',', '.') }} Items
                </div>
                <div class="text-[11px] text-slate-400 font-medium">Jumlah produk yang dibeli</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 space-y-4">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-slate-800 text-base">Daftar Transaksi Pembelian (Kulakan)</h3>

                <div class="w-full sm:w-64">
                    <input wire:model.live="buyingSearch" type="text" placeholder="Cari faktur, supplier, barang..."
                           class="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold text-slate-800 text-xs focus:ring-2 focus:ring-brand-purple" />
                </div>
            </div>

            <!-- Mobile View Cards -->
            <div class="md:hidden space-y-3">
                @forelse($buyingTransactions as $btx)
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="font-mono font-extrabold text-xs text-brand-purple-dark">{{ $btx->invoice_code }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-brand-purple/15 text-brand-purple-dark">
                                {{ $btx->supplier ? $btx->supplier->name : 'Supplier Umum' }}
                            </span>
                        </div>

                        <div class="flex justify-between items-baseline">
                            <div>
                                <div class="text-xs font-bold text-slate-800">{{ $btx->store->name }}</div>
                                <div class="text-[11px] text-slate-500">
                                    Faktur: <span class="font-mono">{{ $btx->invoice_number ?: '-' }}</span>
                                </div>
                            </div>
                            <div class="text-sm font-black text-slate-900">
                                Rp {{ number_format($btx->total_amount, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="flex justify-between text-[11px] text-slate-500 pt-2 border-t border-slate-200">
                            <span>Pembeli: {{ $btx->cashier ?: '-' }}</span>
                            <span>{{ $btx->transaction_date ? $btx->transaction_date->format('d/m/Y H:i') : '-' }}</span>
                        </div>

                        <button wire:click="viewBuyingTransactionDetail({{ $btx->id }})"
                                class="w-full py-2 bg-white border border-slate-300 rounded-xl text-xs font-extrabold text-slate-800 hover:bg-slate-100 flex items-center justify-center gap-1.5 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-brand-purple-dark" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <span>Lihat Detail Items ({{ $btx->total_items }} Items)</span>
                        </button>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-500 text-xs font-semibold">Tidak ada riwayat pembelian ditemukan.</div>
                @endforelse
            </div>

            <!-- Desktop View Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600 font-bold text-xs uppercase border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Kode Transaksi</th>
                            <th class="px-4 py-3">No. Faktur</th>
                            <th class="px-4 py-3">Supplier</th>
                            <th class="px-4 py-3">Cabang Toko</th>
                            <th class="px-4 py-3 text-center">Items</th>
                            <th class="px-4 py-3 text-right">Total Pembelian</th>
                            <th class="px-4 py-3 text-center">Tanggal</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($buyingTransactions as $btx)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-4 py-3 font-mono font-extrabold text-brand-purple-dark text-xs">{{ $btx->invoice_code }}</td>
                                <td class="px-4 py-3 font-mono text-slate-600 text-xs">{{ $btx->invoice_number ?: '-' }}</td>
                                <td class="px-4 py-3 font-extrabold text-slate-900">{{ $btx->supplier ? $btx->supplier->name : 'Supplier Umum' }}</td>
                                <td class="px-4 py-3 font-bold text-slate-700">{{ $btx->store->name }}</td>
                                <td class="px-4 py-3 text-center font-bold text-slate-800">{{ $btx->total_items }}</td>
                                <td class="px-4 py-3 text-right font-black text-slate-900">
                                    Rp {{ number_format($btx->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-center text-xs text-slate-500 font-mono">
                                    {{ $btx->transaction_date ? $btx->transaction_date->format('d/m/Y H:i') : '-' }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button wire:click="viewBuyingTransactionDetail({{ $btx->id }})"
                                            class="px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs rounded-lg">
                                        Detail Items
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-6 text-center text-slate-500 font-medium">Tidak ada transaksi pembelian pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Stock Movement Audit Log Section -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 space-y-3">
        <h3 class="font-extrabold text-slate-800 text-base">Riwayat Mutasi Stok Barang (Audit Log)</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 font-bold text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3">Cabang</th>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3 text-center">Tipe Mutasi</th>
                        <th class="px-4 py-3 text-center">Jumlah</th>
                        <th class="px-4 py-3">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($stockHistories as $sh)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-4 py-2.5 font-mono text-slate-500">{{ $sh->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-2.5 font-bold text-slate-800">{{ $sh->store->name }}</td>
                            <td class="px-4 py-2.5 font-bold text-slate-900">{{ $sh->product->name }}</td>
                            <td class="px-4 py-2.5 text-center">
                                @if($sh->type === 'in')
                                    <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase bg-emerald-100 text-emerald-800">Masuk (+in)</span>
                                @elseif($sh->type === 'out')
                                    <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase bg-rose-100 text-rose-800">Keluar (-out)</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase bg-amber-100 text-amber-800">Penyesuaian</span>
                                @endif
                            </td>
                            <td class="px-4 py-2.5 text-center font-extrabold text-slate-900">{{ $sh->quantity }}</td>
                            <td class="px-4 py-2.5 text-slate-600 font-medium">{{ $sh->note ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-slate-500 font-medium">Tidak ada log mutasi stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Sales Detail Modal -->
    @if($showDetailModal && $selectedTransaction)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-base font-black text-slate-900">Detail Transaksi Penjualan</h3>
                        <p class="text-xs font-mono text-slate-500">{{ $selectedTransaction->invoice_number }}</p>
                    </div>
                    <button wire:click="$set('showDetailModal', false)" class="text-slate-400 hover:text-slate-600 font-bold">✕</button>
                </div>

                <div class="space-y-2 text-xs">
                    <div class="flex justify-between text-slate-600"><span>Cabang:</span><span class="font-bold text-slate-900">{{ $selectedTransaction->store->name }}</span></div>
                    <div class="flex justify-between text-slate-600"><span>Kasir:</span><span class="font-bold text-slate-900">{{ $selectedTransaction->user->name }}</span></div>
                    <div class="flex justify-between text-slate-600"><span>Waktu:</span><span class="text-slate-900 font-mono">{{ $selectedTransaction->created_at->format('d M Y H:i') }}</span></div>
                    <div class="flex justify-between text-slate-600"><span>Metode Pembayaran:</span><span class="font-bold uppercase text-slate-900">{{ $selectedTransaction->payment_method }}</span></div>

                    <div class="border-t border-slate-200 pt-2 space-y-1.5">
                        <div class="font-bold text-slate-700">Daftar Produk:</div>
                        @foreach($selectedTransaction->transactionDetails as $item)
                            <div class="flex justify-between bg-slate-50 p-2 rounded-lg">
                                <div>
                                    <div class="font-bold text-slate-900">{{ $item->product->name }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                                </div>
                                <div class="font-extrabold text-slate-900">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-slate-200 pt-2 flex justify-between font-black text-sm text-slate-900">
                        <span>Total Transaksi:</span>
                        <span>Rp {{ number_format($selectedTransaction->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                <button wire:click="$set('showDetailModal', false)"
                        class="w-full py-2.5 rounded-xl bg-slate-900 text-white font-bold text-xs hover:bg-slate-800">
                    Tutup
                </button>
            </div>
        </div>
    @endif

    <!-- Buying Detail Modal -->
    @if($showBuyingDetailModal && $selectedBuyingTransaction)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-xl space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-base font-black text-slate-900">Detail Faktur Pembelian (Kulakan)</h3>
                        <p class="text-xs font-mono text-brand-purple-dark font-bold">{{ $selectedBuyingTransaction->invoice_code }}</p>
                    </div>
                    <button wire:click="$set('showBuyingDetailModal', false)" class="text-slate-400 hover:text-slate-600 font-bold">✕</button>
                </div>

                <div class="space-y-2 text-xs">
                    <div class="grid grid-cols-2 gap-2 bg-slate-50 p-3 rounded-2xl border border-slate-200">
                        <div><span class="text-slate-500 block">Supplier:</span><span class="font-bold text-slate-900">{{ $selectedBuyingTransaction->supplier ? $selectedBuyingTransaction->supplier->name : 'Supplier Umum' }}</span></div>
                        <div><span class="text-slate-500 block">Cabang Toko:</span><span class="font-bold text-slate-900">{{ $selectedBuyingTransaction->store->name }}</span></div>
                        <div><span class="text-slate-500 block">No. Faktur Supplier:</span><span class="font-mono font-bold text-slate-900">{{ $selectedBuyingTransaction->invoice_number ?: '-' }}</span></div>
                        <div><span class="text-slate-500 block">Tanggal Transaksi:</span><span class="font-mono text-slate-900">{{ $selectedBuyingTransaction->transaction_date ? $selectedBuyingTransaction->transaction_date->format('d M Y H:i') : '-' }}</span></div>
                        <div><span class="text-slate-500 block">Metode Pembayaran:</span><span class="font-bold uppercase text-slate-900">{{ $selectedBuyingTransaction->payment_method }}</span></div>
                        <div><span class="text-slate-500 block">Pembeli / Kasir:</span><span class="font-bold text-slate-900">{{ $selectedBuyingTransaction->cashier ?: '-' }}</span></div>
                    </div>

                    <div class="border-t border-slate-200 pt-3 space-y-2">
                        <div class="font-extrabold text-slate-800 text-xs">
                            Rincian Line Items ({{ count($selectedBuyingTransaction->items) }} Items):
                        </div>

                        <div class="space-y-2">
                            @foreach($selectedBuyingTransaction->items as $bItem)
                                <div class="bg-slate-50 p-3 rounded-2xl border border-slate-200 space-y-1">
                                    <div class="flex justify-between items-start">
                                        <div class="font-extrabold text-slate-900 text-xs">{{ $bItem->item_name }}</div>
                                        <div class="font-black text-slate-900 text-xs">
                                            Rp {{ number_format($bItem->subtotal, 0, ',', '.') }}
                                        </div>
                                    </div>
                                    <div class="flex justify-between text-[11px] text-slate-500">
                                        <span>Qty: {{ $bItem->quantity }} {{ $bItem->unit }}</span>
                                        <span>Harga Satuan: Rp {{ number_format($bItem->unit_price, 0, ',', '.') }}</span>
                                        @if($bItem->discount > 0)
                                            <span class="text-rose-600">Disc: Rp {{ number_format($bItem->discount, 0, ',', '.') }}</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="border-t border-slate-200 pt-3 flex justify-between font-black text-sm text-slate-900">
                        <span>Total Tagihan Pembelian:</span>
                        <span class="text-brand-purple-dark text-base">Rp {{ number_format($selectedBuyingTransaction->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                <button wire:click="$set('showBuyingDetailModal', false)"
                        class="w-full py-2.5 rounded-xl bg-slate-900 text-white font-bold text-xs hover:bg-slate-800">
                    Tutup
                </button>
            </div>
        </div>
    @endif
</div>
