<?php

use App\Models\Store;
use App\Models\Supplier;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('components.layouts.app')] #[Title('Master Supplier - Al-Qisma')] class extends Component
{
    public string $name = '';

    public string $phone = '';

    public ?int $store_id = null;

    public ?int $editingId = null;

    public bool $showModal = false;

    public function openModal(): void
    {
        $this->reset(['name', 'phone', 'store_id', 'editingId']);
        $firstStore = Store::first();
        $this->store_id = $firstStore?->id;
        $this->showModal = true;
    }

    public function editSupplier(int $id): void
    {
        $supplier = Supplier::findOrFail($id);
        $this->editingId = $supplier->id;
        $this->name = $supplier->name;
        $this->phone = $supplier->phone ?? '';
        $this->store_id = $supplier->store_id;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate([
            'store_id' => 'required|exists:stores,id',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
        ]);

        Supplier::updateOrCreate(
            ['id' => $this->editingId],
            ['store_id' => $this->store_id, 'name' => $this->name, 'phone' => $this->phone]
        );

        $this->showModal = false;
        session()->flash('success', 'Data Supplier berhasil disimpan.');
    }

    public function deleteSupplier(int $id): void
    {
        Supplier::destroy($id);
        session()->flash('success', 'Supplier berhasil dihapus.');
    }

    public function with(): array
    {
        return [
            'suppliers' => Supplier::with('store')->get(),
            'stores' => Store::all(),
        ];
    }
};
?>

<div class="space-y-6">
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
        <div>
            <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">Master Supplier</h2>
            <p class="text-xs text-slate-500 font-medium">Kelola daftar pemasok barang per cabang toko</p>
        </div>
        <button wire:click="openModal"
                class="py-2.5 px-4 rounded-xl bg-brand-purple hover:bg-brand-purple-dark text-white font-bold text-xs shadow-md shadow-brand-purple/20 transition flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            <span>Tambah Supplier</span>
        </button>
    </div>

    @if(session()->has('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 font-bold text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Mobile Stacked Cards -->
    <div class="md:hidden space-y-3">
        @foreach($suppliers as $sup)
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm space-y-2">
                <div class="flex items-center justify-between">
                    <h3 class="font-extrabold text-slate-900 text-sm">{{ $sup->name }}</h3>
                    <span class="text-xs font-bold text-brand-purple-dark">{{ $sup->store->name }}</span>
                </div>
                <div class="text-xs text-slate-500 font-mono">Telepon: {{ $sup->phone ?: '-' }}</div>
                <div class="flex gap-2 pt-2 border-t border-slate-100">
                    <button wire:click="editSupplier({{ $sup->id }})" class="py-1 px-3 bg-slate-100 rounded-lg text-xs font-bold text-slate-700">Edit</button>
                    <button wire:click="deleteSupplier({{ $sup->id }})" wire:confirm="Yakin hapus supplier ini?" class="py-1 px-3 bg-rose-50 rounded-lg text-xs font-bold text-rose-600">Hapus</button>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Desktop Table -->
    <div class="hidden md:block bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600 font-bold text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3.5">Nama Supplier</th>
                    <th class="px-4 py-3.5">Cabang</th>
                    <th class="px-4 py-3.5">No. Telepon</th>
                    <th class="px-4 py-3.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($suppliers as $sup)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-4 py-3 font-extrabold text-slate-900">{{ $sup->name }}</td>
                        <td class="px-4 py-3 font-bold text-slate-700">{{ $sup->store->name }}</td>
                        <td class="px-4 py-3 font-mono text-slate-600">{{ $sup->phone ?: '-' }}</td>
                        <td class="px-4 py-3 text-center space-x-2">
                            <button wire:click="editSupplier({{ $sup->id }})" class="px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs rounded-lg">Edit</button>
                            <button wire:click="deleteSupplier({{ $sup->id }})" wire:confirm="Yakin hapus supplier ini?" class="px-3 py-1 bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs rounded-lg">Hapus</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal Form -->
    @if($showModal)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl space-y-4">
                <h3 class="text-lg font-black text-slate-900">{{ $editingId ? 'Edit Supplier' : 'Tambah Supplier' }}</h3>
                <form wire:submit="save" class="space-y-3">
                    <div>
                        <label for="supplierStoreSelect" class="block text-xs font-bold text-slate-700 mb-1">Cabang Toko</label>
                        <select id="supplierStoreSelect" wire:model="store_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold text-slate-800 text-sm">
                            @foreach($stores as $st)
                                <option value="{{ $st->id }}">{{ $st->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="supplierNameInput" class="block text-xs font-bold text-slate-700 mb-1">Nama Supplier / PT</label>
                        <input id="supplierNameInput" wire:model="name" type="text" required class="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 text-sm focus:ring-2 focus:ring-brand-purple" />
                    </div>

                    <div>
                        <label for="supplierPhoneInput" class="block text-xs font-bold text-slate-700 mb-1">No. Telepon / WhatsApp</label>
                        <input id="supplierPhoneInput" wire:model="phone" type="text" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-medium text-slate-900 text-sm focus:ring-2 focus:ring-brand-purple" />
                    </div>

                    <div class="flex gap-2 pt-2">
                        <button type="button" wire:click="$set('showModal', false)" class="flex-1 py-2.5 rounded-xl border border-slate-300 font-bold text-xs text-slate-600 hover:bg-slate-100">Batal</button>
                        <button type="submit" class="flex-1 py-2.5 rounded-xl bg-brand-purple text-white font-bold text-xs hover:bg-brand-purple-dark shadow-md">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
