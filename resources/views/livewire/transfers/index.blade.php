<div class="space-y-4 pb-20 md:pb-6">
    <!-- Header -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between gap-3">
            <div class="min-w-0">
                <h2 class="text-lg md:text-xl font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-brand-purple-dark shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                    <span class="truncate">Transfer Stok</span>
                </h2>
                <p class="text-[11px] text-slate-500 font-medium mt-0.5 hidden md:block">Distribusi barang & sinkronisasi HPP/Harga antar toko Al-Qisma</p>
            </div>

            <a href="{{ route('transfers.create') }}" wire:navigate
               class="shrink-0 py-2.5 px-4 rounded-xl bg-brand-purple hover:bg-brand-purple-dark text-white font-bold text-xs shadow-md shadow-brand-purple/20 transition flex items-center gap-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                <span class="hidden sm:inline">Buat Transfer</span>
                <span class="sm:hidden">Buat</span>
            </a>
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

    <!-- Filters & Search -->
    <div class="bg-white p-3 md:p-4 rounded-2xl border border-slate-200 shadow-sm space-y-2.5 md:space-y-0 md:grid md:grid-cols-4 md:gap-3">
        <div>
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Cari</label>
            <input wire:model.live.debounce.200ms="search" type="text"
                   placeholder="Kode, toko, atau produk..."
                   class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-800 focus:ring-2 focus:ring-brand-purple" />
        </div>

        <div>
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Status</label>
            <select wire:model.live="statusFilter"
                    class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-800 focus:ring-2 focus:ring-brand-purple">
                <option value="">Semua</option>
                <option value="pending">Pending</option>
                <option value="in_transit">In Transit</option>
                <option value="received">Received</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>

        <div>
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Asal</label>
            <select wire:model.live="sourceStoreFilter"
                    class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-800 focus:ring-2 focus:ring-brand-purple">
                <option value="">Semua Asal</option>
                @foreach($stores as $st)
                    <option value="{{ $st->id }}">{{ $st->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Tujuan</label>
            <select wire:model.live="destinationStoreFilter"
                    class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-800 focus:ring-2 focus:ring-brand-purple">
                <option value="">Semua Tujuan</option>
                @foreach($stores as $st)
                    <option value="{{ $st->id }}">{{ $st->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Mobile Card List -->
    <div class="md:hidden space-y-3">
        @forelse($transfers as $trf)
            <a href="{{ route('transfers.show', $trf->id) }}" wire:navigate
               class="block bg-white p-4 rounded-2xl border border-slate-200 shadow-sm space-y-2.5 active:scale-[0.99] transition">
                <!-- Top: Code + Status -->
                <div class="flex items-center justify-between gap-2">
                    <span class="font-extrabold text-slate-900 text-sm font-mono truncate">{{ $trf->transfer_number }}</span>
                    @if($trf->status === 'pending')
                        <span class="shrink-0 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800">Pending</span>
                    @elseif($trf->status === 'in_transit')
                        <span class="shrink-0 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-sky-100 text-sky-800">In Transit</span>
                    @elseif($trf->status === 'received')
                        <span class="shrink-0 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800">Received</span>
                    @else
                        <span class="shrink-0 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-slate-100 text-slate-500">Cancelled</span>
                    @endif
                </div>

                <!-- Store Direction Row -->
                <div class="flex items-center gap-2 text-xs font-semibold text-slate-700 bg-slate-50 p-2.5 rounded-xl">
                    <div class="flex-1 min-w-0">
                        <span class="text-[10px] text-slate-400 block uppercase">Dari</span>
                        <span class="block truncate">{{ $trf->sourceStore->name }}</span>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                    <div class="flex-1 min-w-0 text-right">
                        <span class="text-[10px] text-slate-400 block uppercase">Ke</span>
                        <span class="block truncate">{{ $trf->destinationStore->name }}</span>
                    </div>
                </div>

                <!-- Meta row -->
                <div class="flex items-center justify-between text-[11px] text-slate-400 font-medium">
                    <span>{{ $trf->items->count() }} item · {{ $trf->items->sum('qty_shipped') }} pcs</span>
                    <span>{{ $trf->created_at->format('d M Y, H:i') }}</span>
                </div>
            </a>
        @empty
            <div class="bg-white p-10 rounded-2xl border border-slate-200 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto text-slate-200 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                </svg>
                <p class="text-slate-400 font-medium text-sm">Belum ada transfer stok.</p>
                <a href="{{ route('transfers.create') }}" wire:navigate class="mt-3 inline-block text-brand-purple font-bold text-xs hover:underline">+ Buat Transfer Baru</a>
            </div>
        @endforelse
    </div>

    <!-- Desktop Table -->
    <div class="hidden md:block bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-sm text-slate-700">
            <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[11px] tracking-wider border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Kode Transfer</th>
                    <th class="px-5 py-3.5">Toko Asal</th>
                    <th class="px-5 py-3.5">Toko Tujuan</th>
                    <th class="px-5 py-3.5 text-center">Jumlah</th>
                    <th class="px-5 py-3.5">Pengirim</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5">Tanggal</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-medium">
                @forelse($transfers as $trf)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-5 py-4 font-extrabold text-slate-900 font-mono">{{ $trf->transfer_number }}</td>
                        <td class="px-5 py-4 font-bold text-slate-800">{{ $trf->sourceStore->name }}</td>
                        <td class="px-5 py-4 font-bold text-slate-800">{{ $trf->destinationStore->name }}</td>
                        <td class="px-5 py-4 text-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-slate-100 text-slate-700">
                                {{ $trf->items->count() }} item ({{ $trf->items->sum('qty_shipped') }} pcs)
                            </span>
                        </td>
                        <td class="px-5 py-4 text-slate-600 text-xs">{{ $trf->sender?->name ?? '-' }}</td>
                        <td class="px-5 py-4">
                            @if($trf->status === 'pending')
                                <span class="px-2.5 py-1 rounded-full text-xs font-extrabold bg-amber-100 text-amber-800">Pending</span>
                            @elseif($trf->status === 'in_transit')
                                <span class="px-2.5 py-1 rounded-full text-xs font-extrabold bg-sky-100 text-sky-800">In Transit</span>
                            @elseif($trf->status === 'received')
                                <span class="px-2.5 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-800">Received</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-extrabold bg-slate-100 text-slate-600">Cancelled</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-xs text-slate-500">{{ $trf->created_at->format('d M Y, H:i') }}</td>
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('transfers.show', $trf->id) }}" wire:navigate
                               class="inline-flex items-center gap-1 py-1.5 px-3 rounded-lg bg-slate-100 hover:bg-brand-purple hover:text-white text-slate-700 text-xs font-bold transition">
                                <span>Detail</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-8 text-center text-slate-400 font-medium">
                            Belum ada data transfer stok.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
