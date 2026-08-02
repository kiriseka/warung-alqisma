<div class="space-y-4 pb-20 md:pb-6">
    <!-- Header -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <div class="flex items-center gap-2">
            <a href="{{ route('transfers.index') }}" wire:navigate class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div class="min-w-0">
                <h2 class="text-lg font-extrabold text-slate-800 tracking-tight">Buat Transfer Stok</h2>
                <p class="text-[11px] text-slate-500 font-medium hidden sm:block">Pilih toko asal, tujuan, dan daftar produk</p>
            </div>
        </div>
    </div>

    @if(session()->has('warning'))
        <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 font-bold text-xs">{{ session('warning') }}</div>
    @endif
    @if(session()->has('error'))
        <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 font-bold text-xs">{{ session('error') }}</div>
    @endif

    <!-- Store Selection (always stacked on mobile, inline on desktop) -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm space-y-3">
        <h3 class="font-extrabold text-xs text-slate-900 uppercase tracking-wider">1. Pengaturan Toko</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Toko Asal (Pengirim)</label>
                <select wire:model.live="source_store_id"
                        class="w-full px-3 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-800 text-sm focus:ring-2 focus:ring-brand-purple">
                    @foreach($stores as $st)
                        <option value="{{ $st->id }}">{{ $st->name }}</option>
                    @endforeach
                </select>
                @error('source_store_id') <span class="text-[11px] text-rose-500 mt-0.5 block font-semibold">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Toko Tujuan (Penerima)</label>
                <select wire:model.live="destination_store_id"
                        class="w-full px-3 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-800 text-sm focus:ring-2 focus:ring-brand-purple">
                    @foreach($stores as $st)
                        <option value="{{ $st->id }}" {{ $st->id === $source_store_id ? 'disabled' : '' }}>
                            {{ $st->name }} {{ $st->id === $source_store_id ? '(Toko Asal)' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('destination_store_id') <span class="text-[11px] text-rose-500 mt-0.5 block font-semibold">{{ $message }}</span> @enderror
            </div>
        </div>

        <div>
            <label class="block text-[11px] font-bold text-slate-600 mb-1">Catatan (Opsional)</label>
            <textarea wire:model="note" rows="2" placeholder="Catatan pengiriman..."
                      class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-medium text-slate-800 focus:ring-2 focus:ring-brand-purple"></textarea>
        </div>
    </div>

    <!-- Product Adder -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm space-y-3">
        <h3 class="font-extrabold text-xs text-slate-900 uppercase tracking-wider">2. Tambah Produk</h3>

        <div>
            <label class="block text-[11px] font-bold text-slate-600 mb-1">Produk Tersedia</label>
            <select wire:model.live="selected_product_id"
                    class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-brand-purple">
                <option value="">-- Pilih Produk --</option>
                @foreach($sourceProducts as $sp)
                    <option value="{{ $sp->product_id }}">
                        {{ $sp->product->name }} (Stok: {{ $sp->stock }})
                    </option>
                @endforeach
            </select>
            @error('selected_product_id') <span class="text-[11px] text-rose-500 mt-0.5 block font-semibold">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-end gap-2">
            <div class="flex-1">
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Jumlah (pcs)</label>
                <input wire:model="qty_to_add" type="number" min="1"
                       class="w-full px-3 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-800 text-sm focus:ring-2 focus:ring-brand-purple" />
                @error('qty_to_add') <span class="text-[11px] text-rose-500 mt-0.5 block font-semibold">{{ $message }}</span> @enderror
            </div>
            <button wire:click="addItem" type="button"
                    class="shrink-0 h-[42px] px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition flex items-center gap-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah</span>
            </button>
        </div>
    </div>

    <!-- Items List -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm space-y-3">
        <div class="flex items-center justify-between">
            <h3 class="font-extrabold text-xs text-slate-900 uppercase tracking-wider">3. Daftar Transfer</h3>
            <span class="text-[11px] font-extrabold text-brand-purple bg-brand-purple/10 px-2 py-0.5 rounded-full">
                {{ count($items) }} item
            </span>
        </div>

        @error('items')
            <div class="p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-[11px] font-bold">{{ $message }}</div>
        @enderror

        <!-- Mobile Item Cards -->
        <div class="md:hidden space-y-2.5">
            @forelse($items as $index => $item)
                <div class="bg-slate-50 p-3 rounded-xl border border-slate-100 space-y-2">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <span class="font-extrabold text-slate-900 text-sm block truncate">{{ $item['product_name'] }}</span>
                            <span class="text-[10px] text-slate-400 font-mono">{{ $item['product_sku'] }}</span>
                        </div>
                        <button wire:click="removeItem({{ $index }})" type="button"
                                class="shrink-0 p-1 rounded-lg text-rose-400 hover:text-rose-600 hover:bg-rose-50 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>

                    <div class="grid grid-cols-3 gap-2 text-[11px]">
                        <div>
                            <span class="text-slate-400 block">Stok Asal</span>
                            <span class="font-bold text-slate-700">{{ $item['available_stock'] }} pcs</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">HPP</span>
                            <span class="font-bold text-slate-700 font-mono">Rp {{ number_format($item['purchase_price'], 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Harga Jual</span>
                            <span class="font-bold text-brand-purple-dark font-mono">Rp {{ number_format($item['selling_price'], 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-1 border-t border-slate-200/60">
                        <span class="text-[11px] font-bold text-slate-500">Qty Transfer:</span>
                        <input type="number" min="1" max="{{ $item['available_stock'] }}"
                               value="{{ $item['qty_shipped'] }}"
                               wire:change="updateItemQty({{ $index }}, $event.target.value)"
                               class="w-20 px-2 py-1 text-center font-bold text-slate-900 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-brand-purple" />
                        <span class="text-[11px] text-slate-400">pcs</span>
                    </div>
                </div>
            @empty
                <div class="py-6 text-center text-slate-400 text-xs font-medium">
                    Belum ada produk ditambahkan. Pilih produk di atas.
                </div>
            @endforelse
        </div>

        <!-- Desktop Table -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-3 py-3">Nama Produk</th>
                        <th class="px-3 py-3 text-center">Stok Asal</th>
                        <th class="px-3 py-3 text-right">HPP</th>
                        <th class="px-3 py-3 text-right">Harga Jual</th>
                        <th class="px-3 py-3 text-center w-28">Qty Transfer</th>
                        <th class="px-3 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($items as $index => $item)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-3 py-3.5 font-bold text-slate-900">
                                {{ $item['product_name'] }}
                                <span class="block text-[10px] text-slate-400 font-mono">{{ $item['product_sku'] }}</span>
                            </td>
                            <td class="px-3 py-3.5 text-center font-bold text-slate-600">{{ $item['available_stock'] }} pcs</td>
                            <td class="px-3 py-3.5 text-right font-mono text-slate-600">Rp {{ number_format($item['purchase_price'], 0, ',', '.') }}</td>
                            <td class="px-3 py-3.5 text-right font-mono text-slate-600">Rp {{ number_format($item['selling_price'], 0, ',', '.') }}</td>
                            <td class="px-3 py-3.5 text-center">
                                <input type="number" min="1" max="{{ $item['available_stock'] }}"
                                       value="{{ $item['qty_shipped'] }}"
                                       wire:change="updateItemQty({{ $index }}, $event.target.value)"
                                       class="w-20 px-2 py-1 text-center font-bold text-slate-900 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-brand-purple" />
                            </td>
                            <td class="px-3 py-3.5 text-right">
                                <button wire:click="removeItem({{ $index }})" type="button" class="text-rose-500 hover:text-rose-700 font-bold p-1 rounded hover:bg-rose-50 transition">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-8 text-center text-slate-400 font-medium">
                                Belum ada produk. Pilih produk dari panel di atas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Submit Action Buttons -->
        @if(count($items) > 0)
            <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center sm:justify-end gap-2.5">
                <button wire:click="saveDraft" type="button"
                        class="w-full sm:w-auto py-3 sm:py-2.5 px-5 rounded-xl border border-slate-300 text-slate-700 font-bold text-xs hover:bg-slate-100 transition text-center">
                    Simpan Draft
                </button>
                <button wire:click="dispatchNow" type="button"
                        class="w-full sm:w-auto py-3 sm:py-2.5 px-5 rounded-xl bg-brand-purple hover:bg-brand-purple-dark text-white font-bold text-xs shadow-md shadow-brand-purple/20 transition flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                    </svg>
                    <span>Kirim Sekarang</span>
                </button>
            </div>
        @endif
    </div>
</div>
