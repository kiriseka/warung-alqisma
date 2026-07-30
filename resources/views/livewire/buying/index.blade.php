<div class="space-y-4 md:space-y-6 max-w-4xl mx-auto">
    <!-- Top Action Header -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('reports', ['tab' => 'buying']) }}" wire:navigate
               class="p-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h2 class="text-lg md:text-xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-brand-purple-dark" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Input Pembelian Baru (Kulakan)
                </h2>
                <p class="text-xs text-slate-500 font-medium">Tambah faktur/struk belanja pasokan stok dari supplier</p>
            </div>
        </div>

        <a href="{{ route('reports', ['tab' => 'buying']) }}" wire:navigate
           class="text-xs font-bold text-brand-purple-dark hover:underline">
            Lihat Riwayat Pembelian →
        </a>
    </div>

    @if(session()->has('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 font-bold text-sm">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit="save" class="space-y-4 md:space-y-6">
        <!-- Header Metadata Form Card -->
        <div class="bg-white p-4 md:p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-600 border-b border-slate-100 pb-2">
                Data Faktur / Struk
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 md:gap-4">
                <!-- Store Select -->
                <div>
                    <label for="buyingStoreSelect" class="block text-xs font-bold text-slate-700 mb-1">Cabang Toko</label>
                    <select id="buyingStoreSelect" wire:model.live="selectedStoreId" required
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 text-xs focus:ring-2 focus:ring-brand-purple">
                        @foreach($stores as $st)
                            <option value="{{ $st->id }}">{{ $st->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Supplier Select -->
                <div>
                    <label for="buyingSupplierSelect" class="block text-xs font-bold text-slate-700 mb-1">Supplier / Toko Pemasok</label>
                    <select id="buyingSupplierSelect" wire:model.live="supplier_id"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 text-xs focus:ring-2 focus:ring-brand-purple">
                        <option value="">-- Ketik Nama Baru Di Bawah --</option>
                        @foreach($suppliers as $sup)
                            <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- New Supplier Name Input -->
                @if(!$supplier_id)
                    <div>
                        <label for="newSupplierInput" class="block text-xs font-bold text-slate-700 mb-1">Nama Supplier Baru</label>
                        <input id="newSupplierInput" wire:model="new_supplier_name" type="text" placeholder="Contoh: Toko Berkah Rempah"
                               class="w-full px-3 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 text-xs focus:ring-2 focus:ring-brand-purple" />
                    </div>
                @endif

                <!-- Invoice Code -->
                <div>
                    <label for="invoiceCodeInput" class="block text-xs font-bold text-slate-700 mb-1">Kode Transaksi (Internal)</label>
                    <input id="invoiceCodeInput" wire:model="invoice_code" type="text" readonly
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 font-mono font-bold text-slate-700 text-xs" />
                </div>

                <!-- Invoice Number -->
                <div>
                    <label for="invoiceNumberInput" class="block text-xs font-bold text-slate-700 mb-1">No. Faktur / Struk Supplier (Opsional)</label>
                    <input id="invoiceNumberInput" wire:model="invoice_number" type="text" placeholder="Contoh: T2607210148"
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-300 font-mono font-bold text-slate-900 text-xs focus:ring-2 focus:ring-brand-purple" />
                </div>

                <!-- Transaction Date -->
                <div>
                    <label for="transactionDateInput" class="block text-xs font-bold text-slate-700 mb-1">Tanggal & Waktu Transaksi</label>
                    <input id="transactionDateInput" wire:model="transaction_date" type="datetime-local" required
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 text-xs focus:ring-2 focus:ring-brand-purple" />
                </div>

                <!-- Payment Method -->
                <div>
                    <label for="paymentMethodSelect" class="block text-xs font-bold text-slate-700 mb-1">Metode Pembayaran</label>
                    <select id="paymentMethodSelect" wire:model="payment_method" required
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 text-xs focus:ring-2 focus:ring-brand-purple">
                        <option value="CASH">CASH (Tunai)</option>
                        <option value="TRANSFER">TRANSFER (Nontunai)</option>
                        <option value="TEMPO">TEMPO (Kredit / Hutang)</option>
                    </select>
                </div>

                <!-- Cashier / Buyer Name -->
                <div>
                    <label for="cashierInput" class="block text-xs font-bold text-slate-700 mb-1">Nama Pembeli / Penanggungjawab</label>
                    <input id="cashierInput" wire:model="cashier" type="text" required
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 text-xs focus:ring-2 focus:ring-brand-purple" />
                </div>
            </div>
        </div>

        <!-- Dynamic Items Builder Card -->
        <div class="bg-white p-4 md:p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-600">
                    Daftar Barang Belanja ({{ count($items) }} Items)
                </h3>

                <button type="button" wire:click="addItemRow"
                        class="py-1.5 px-3 rounded-xl bg-brand-purple hover:bg-brand-purple-dark text-white font-bold text-xs shadow-sm flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    <span>Tambah Baris</span>
                </button>
            </div>

            <!-- Items Stacked Cards (Mobile & Desktop Responsive) -->
            <div class="space-y-3">
                @foreach($items as $index => $item)
                    <div wire:key="buying-item-{{ $index }}"
                         class="p-3 md:p-4 rounded-2xl border border-slate-200 bg-slate-50/70 hover:bg-slate-50 transition space-y-3 relative">
                        
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-black text-brand-purple-dark">Barang #{{ $index + 1 }}</span>
                            @if(count($items) > 1)
                                <button type="button" wire:click="removeItemRow({{ $index }})"
                                        class="p-1 text-rose-600 hover:bg-rose-50 rounded-lg transition font-bold text-xs flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    <span>Hapus</span>
                                </button>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                            <!-- Product Select or Custom Name -->
                            <div class="sm:col-span-2">
                                <label for="productSelect-{{ $index }}" class="block text-[11px] font-bold text-slate-600 mb-1">Pilih Produk (Katalog)</label>
                                <select id="productSelect-{{ $index }}" wire:model.live="items.{{ $index }}.product_id"
                                        class="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold text-slate-800 text-xs mb-1.5 focus:ring-2 focus:ring-brand-purple">
                                    <option value="">-- Ketik Nama Produk Baru / Manual --</option>
                                    @foreach($products as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->sku }})</option>
                                    @endforeach
                                </select>

                                <input wire:model.live="items.{{ $index }}.item_name" type="text" placeholder="Nama Produk / Barang" required
                                       class="w-full px-3 py-2 rounded-xl border border-slate-300 font-extrabold text-slate-900 text-xs focus:ring-2 focus:ring-brand-purple" />
                            </div>

                            <!-- Qty & Unit -->
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label for="qtyInput-{{ $index }}" class="block text-[11px] font-bold text-slate-600 mb-1">Jumlah (Qty)</label>
                                    <input id="qtyInput-{{ $index }}" wire:model.live="items.{{ $index }}.quantity" type="number" step="0.01" min="0.01" required
                                           class="w-full px-3 py-2 rounded-xl border border-slate-300 font-extrabold text-slate-900 text-xs focus:ring-2 focus:ring-brand-purple" />
                                </div>
                                <div>
                                    <label for="unitInput-{{ $index }}" class="block text-[11px] font-bold text-slate-600 mb-1">Satuan</label>
                                    <input id="unitInput-{{ $index }}" wire:model="items.{{ $index }}.unit" type="text" placeholder="PCS / KRT" required
                                           class="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold text-slate-800 text-xs uppercase focus:ring-2 focus:ring-brand-purple" />
                                </div>
                            </div>

                            <!-- Unit Price & Subtotal -->
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label for="priceInput-{{ $index }}" class="block text-[11px] font-bold text-slate-600 mb-1">Harga Beli Satuan (Rp)</label>
                                    <input id="priceInput-{{ $index }}" wire:model.live="items.{{ $index }}.unit_price" type="number" step="1" min="0" required
                                           class="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 text-xs focus:ring-2 focus:ring-brand-purple" />
                                </div>
                                <div>
                                    <label for="discountInput-{{ $index }}" class="block text-[11px] font-bold text-slate-600 mb-1">Diskon (Rp)</label>
                                    <input id="discountInput-{{ $index }}" wire:model.live="items.{{ $index }}.discount" type="number" step="1" min="0"
                                           class="w-full px-3 py-2 rounded-xl border border-slate-300 font-medium text-slate-900 text-xs focus:ring-2 focus:ring-brand-purple" />
                                </div>
                            </div>
                        </div>

                        <!-- Subtotal Line Preview -->
                        <div class="pt-2 border-t border-slate-200/80 flex justify-between items-center text-xs">
                            <span class="font-semibold text-slate-500">Subtotal Item:</span>
                            <span class="font-black text-slate-900">
                                Rp {{ number_format($item['subtotal'] ?? 0, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Order Summary & Submit Card -->
        <div class="bg-gradient-to-tr from-slate-900 to-slate-800 p-4 md:p-6 rounded-2xl text-white shadow-lg space-y-4">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 border-b border-slate-700 pb-3">
                <div>
                    <span class="text-xs text-slate-400 font-bold uppercase tracking-wider block">Ringkasan Pembelian</span>
                    <div class="text-xs text-slate-300">
                        Total {{ $this->totalItems }} Item Unit
                    </div>
                </div>
                <div class="text-left sm:text-right">
                    <span class="text-xs text-slate-400 font-bold uppercase tracking-wider block">Total Tagihan (Rp)</span>
                    <div class="text-2xl md:text-3xl font-black text-brand-green">
                        Rp {{ number_format($this->totalAmount, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <!-- Auto Stock Option -->
            <div class="flex items-center gap-2">
                <input id="updateStockCheck" type="checkbox" wire:model="update_stock"
                       class="w-4 h-4 rounded text-brand-purple focus:ring-brand-purple border-slate-600 bg-slate-800" />
                <label for="updateStockCheck" class="text-xs font-bold text-slate-200 cursor-pointer">
                    Otomatis tambahkan jumlah fisik barang ke Stok Cabang & Audit Log Mutasi Stok
                </label>
            </div>

            <!-- Submit Button -->
            <div class="flex gap-3 pt-2">
                <a href="{{ route('reports', ['tab' => 'buying']) }}" wire:navigate
                   class="py-3 px-5 rounded-xl border border-slate-600 text-slate-300 font-bold text-xs hover:bg-slate-800 transition text-center">
                    Batal
                </a>
                <button type="submit"
                        class="flex-1 py-3 px-6 rounded-xl bg-gradient-to-r from-brand-purple to-brand-purple-dark text-white font-extrabold text-sm shadow-md shadow-brand-purple/40 hover:opacity-95 transition flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Simpan & Catat Pembelian</span>
                </button>
            </div>
        </div>
    </form>
</div>
