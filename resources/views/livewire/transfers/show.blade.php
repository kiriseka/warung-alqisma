<div class="space-y-4 pb-20 md:pb-6">
    <!-- Header -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm space-y-3">
        <div class="flex items-center gap-2">
            <a href="{{ route('transfers.index') }}" wire:navigate class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div class="min-w-0 flex-1">
                <div class="flex items-center gap-2 flex-wrap">
                    <h2 class="text-base md:text-xl font-extrabold text-slate-800 font-mono tracking-tight truncate">{{ $transfer->transfer_number }}</h2>
                    @if($transfer->status === 'pending')
                        <span class="shrink-0 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800">Pending</span>
                    @elseif($transfer->status === 'in_transit')
                        <span class="shrink-0 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-sky-100 text-sky-800">In Transit</span>
                    @elseif($transfer->status === 'received')
                        <span class="shrink-0 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800">Diterima</span>
                    @else
                        <span class="shrink-0 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-slate-100 text-slate-500">Dibatalkan</span>
                    @endif
                </div>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">{{ $transfer->created_at->format('d M Y, H:i') }} · {{ $transfer->sender?->name ?? 'Sistem' }}</p>
            </div>
        </div>
    </div>

    @if(session()->has('success'))
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 font-bold text-xs flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session()->has('error'))
        <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 font-bold text-xs flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Workflow Progress -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between text-[11px] font-extrabold text-slate-600 max-w-sm mx-auto">
            <div class="flex flex-col items-center gap-1">
                <div class="w-7 h-7 rounded-full flex items-center justify-center text-[11px] font-bold {{ in_array($transfer->status, ['pending', 'in_transit', 'received']) ? 'bg-brand-purple text-white shadow-sm shadow-brand-purple/30' : 'bg-slate-200 text-slate-400' }}">
                    @if(in_array($transfer->status, ['in_transit', 'received']))
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                    @else
                        1
                    @endif
                </div>
                <span>Draft</span>
            </div>

            <div class="flex-1 h-0.5 mx-2 rounded {{ in_array($transfer->status, ['in_transit', 'received']) ? 'bg-brand-purple' : 'bg-slate-200' }}"></div>

            <div class="flex flex-col items-center gap-1">
                <div class="w-7 h-7 rounded-full flex items-center justify-center text-[11px] font-bold {{ in_array($transfer->status, ['in_transit', 'received']) ? 'bg-brand-purple text-white shadow-sm shadow-brand-purple/30' : 'bg-slate-200 text-slate-400' }}">
                    @if($transfer->status === 'received')
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                    @else
                        2
                    @endif
                </div>
                <span>Dikirim</span>
            </div>

            <div class="flex-1 h-0.5 mx-2 rounded {{ $transfer->status === 'received' ? 'bg-emerald-500' : 'bg-slate-200' }}"></div>

            <div class="flex flex-col items-center gap-1">
                <div class="w-7 h-7 rounded-full flex items-center justify-center text-[11px] font-bold {{ $transfer->status === 'received' ? 'bg-emerald-500 text-white shadow-sm shadow-emerald-500/30' : 'bg-slate-200 text-slate-400' }}">
                    @if($transfer->status === 'received')
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                    @else
                        3
                    @endif
                </div>
                <span>Diterima</span>
            </div>
        </div>
    </div>

    <!-- Store Direction -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <div class="flex items-center gap-3">
            <div class="flex-1 min-w-0 bg-slate-50 p-3 rounded-xl border border-slate-100">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Toko Asal</span>
                <span class="font-extrabold text-slate-900 text-sm block truncate">{{ $transfer->sourceStore->name }}</span>
                @if($transfer->sourceStore->address)
                    <span class="text-[11px] text-slate-400 block truncate">{{ $transfer->sourceStore->address }}</span>
                @endif
            </div>

            <div class="shrink-0 w-8 h-8 rounded-full bg-brand-purple/10 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-brand-purple" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </div>

            <div class="flex-1 min-w-0 bg-slate-50 p-3 rounded-xl border border-slate-100">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Toko Tujuan</span>
                <span class="font-extrabold text-slate-900 text-sm block truncate">{{ $transfer->destinationStore->name }}</span>
                @if($transfer->destinationStore->address)
                    <span class="text-[11px] text-slate-400 block truncate">{{ $transfer->destinationStore->address }}</span>
                @endif
            </div>
        </div>

        @if($transfer->note)
            <div class="mt-3 p-2.5 bg-amber-50/60 rounded-xl border border-amber-100 text-[11px] text-amber-900">
                <span class="font-bold">Catatan:</span> {{ $transfer->note }}
            </div>
        @endif
    </div>

    <!-- Audit Trail -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <h3 class="font-extrabold text-xs text-slate-900 uppercase tracking-wider mb-3">Audit Trail</h3>
        <div class="grid grid-cols-2 gap-x-4 gap-y-2.5 text-[11px] text-slate-700 font-medium">
            <div class="text-slate-400">Pengirim</div>
            <div class="font-bold text-slate-900 text-right">{{ $transfer->sender?->name ?? '-' }}</div>

            <div class="text-slate-400">Waktu Kirim</div>
            <div class="font-bold text-slate-900 text-right">{{ $transfer->shipped_at ? $transfer->shipped_at->format('d M Y, H:i') : '-' }}</div>

            <div class="text-slate-400">Penerima</div>
            <div class="font-bold text-slate-900 text-right">{{ $transfer->receiver?->name ?? '-' }}</div>

            <div class="text-slate-400">Waktu Terima</div>
            <div class="font-bold text-slate-900 text-right">{{ $transfer->received_at ? $transfer->received_at->format('d M Y, H:i') : '-' }}</div>
        </div>
    </div>

    <!-- Items -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm space-y-3">
        <h3 class="font-extrabold text-xs text-slate-900 uppercase tracking-wider">Daftar Produk ({{ $transfer->items->count() }} item)</h3>

        <!-- Mobile Item Cards -->
        <div class="md:hidden space-y-2.5">
            @foreach($transfer->items as $item)
                @php
                    $currentReceived = $receivedQuantities[$item->id] ?? $item->qty_received ?? $item->qty_shipped;
                    $diff = $item->qty_shipped - $currentReceived;
                @endphp
                <div class="bg-slate-50 p-3 rounded-xl border border-slate-100 space-y-2">
                    <!-- Product Name -->
                    <div>
                        <span class="font-extrabold text-slate-900 text-sm block">{{ $item->product->name }}</span>
                        <span class="text-[10px] text-slate-400 font-mono">{{ $item->product->sku }}</span>
                    </div>

                    <!-- Pricing Row -->
                    <div class="grid grid-cols-2 gap-2 text-[11px]">
                        <div>
                            <span class="text-slate-400 block">HPP (COGS)</span>
                            <span class="font-bold text-slate-700 font-mono">Rp {{ number_format($item->purchase_price, 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Harga Jual</span>
                            <span class="font-bold text-brand-purple-dark font-mono">Rp {{ number_format($item->selling_price, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Quantities Row -->
                    <div class="pt-2 border-t border-slate-200/60 space-y-2">
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="text-slate-500 font-medium">Qty Dikirim</span>
                            <span class="font-extrabold text-slate-900">{{ $item->qty_shipped }} pcs</span>
                        </div>

                        <div class="flex items-center justify-between text-[11px]">
                            <span class="text-slate-500 font-medium">Qty Diterima</span>
                            @if($transfer->status === 'in_transit')
                                <input type="number" min="0" max="{{ $item->qty_shipped }}"
                                       wire:model="receivedQuantities.{{ $item->id }}"
                                       class="w-20 px-2 py-1.5 text-center font-bold text-slate-900 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-brand-purple" />
                            @else
                                <span class="font-extrabold {{ $item->qty_received !== null && $item->qty_received < $item->qty_shipped ? 'text-amber-600' : 'text-slate-800' }}">
                                    {{ $item->qty_received !== null ? $item->qty_received . ' pcs' : '-' }}
                                </span>
                            @endif
                        </div>

                        @if($diff > 0)
                            <div class="flex items-center justify-end">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z" /></svg>
                                    -{{ $diff }} pcs hilang/rusak
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Desktop Table -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3 text-right">HPP (COGS)</th>
                        <th class="px-4 py-3 text-right">Harga Jual</th>
                        <th class="px-4 py-3 text-center">Qty Dikirim</th>
                        <th class="px-4 py-3 text-center">Qty Diterima</th>
                        <th class="px-4 py-3 text-center">Selisih</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @foreach($transfer->items as $item)
                        @php
                            $currentReceived = $receivedQuantities[$item->id] ?? $item->qty_received ?? $item->qty_shipped;
                            $diff = $item->qty_shipped - $currentReceived;
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-4 py-3.5 font-bold text-slate-900">
                                {{ $item->product->name }}
                                <span class="block text-[10px] text-slate-400 font-mono">{{ $item->product->sku }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-right font-mono text-slate-800 font-bold">Rp {{ number_format($item->purchase_price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3.5 text-right font-mono text-slate-800 font-bold">Rp {{ number_format($item->selling_price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3.5 text-center font-bold text-slate-900">{{ $item->qty_shipped }} pcs</td>
                            <td class="px-4 py-3.5 text-center">
                                @if($transfer->status === 'in_transit')
                                    <input type="number" min="0" max="{{ $item->qty_shipped }}"
                                           wire:model="receivedQuantities.{{ $item->id }}"
                                           class="w-20 px-2 py-1 text-center font-bold text-slate-900 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-brand-purple" />
                                @else
                                    <span class="font-bold {{ $item->qty_received !== null && $item->qty_received < $item->qty_shipped ? 'text-amber-600' : 'text-slate-800' }}">
                                        {{ $item->qty_received !== null ? $item->qty_received . ' pcs' : '-' }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                @if($diff > 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-700">-{{ $diff }} pcs</span>
                                @else
                                    <span class="text-slate-300 text-[10px]">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Action Buttons (contextual based on status) -->
    @if(in_array($transfer->status, ['pending', 'in_transit']))
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm space-y-2.5">
            @if($transfer->status === 'pending')
                <button wire:click="dispatchTransfer"
                        class="w-full py-3.5 rounded-xl bg-brand-purple hover:bg-brand-purple-dark text-white font-bold text-sm shadow-lg shadow-brand-purple/20 transition flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                    </svg>
                    <span>Kirim Stok Sekarang</span>
                </button>
                <button wire:click="cancelTransfer"
                        wire:confirm="Yakin ingin membatalkan draft transfer ini?"
                        class="w-full py-3 rounded-xl border border-slate-200 text-slate-500 font-bold text-xs hover:bg-slate-50 transition text-center">
                    Batalkan Draft
                </button>
            @elseif($transfer->status === 'in_transit')
                <button wire:click="receiveTransfer"
                        class="w-full py-3.5 rounded-xl bg-brand-green-dark hover:bg-brand-green text-white font-bold text-sm shadow-lg shadow-brand-green-dark/20 transition flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Konfirmasi Terima Barang</span>
                </button>
                <button wire:click="cancelTransfer"
                        wire:confirm="Yakin ingin membatalkan transfer in-transit ini? Stok akan dikembalikan ke toko asal."
                        class="w-full py-3 rounded-xl border border-rose-200 text-rose-500 font-bold text-xs hover:bg-rose-50 transition text-center">
                    Batalkan Transfer (Stok Dikembalikan)
                </button>
            @endif
        </div>
    @endif
</div>
