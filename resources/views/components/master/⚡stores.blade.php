<?php

use App\Models\Store;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('components.layouts.app')] #[Title('Master Cabang Toko - Al-Qisma')] class extends Component
{
    public string $name = '';

    public string $address = '';

    public ?int $editingId = null;

    public bool $showModal = false;

    public function openModal(): void
    {
        $this->reset(['name', 'address', 'editingId']);
        $this->showModal = true;
    }

    public function editStore(int $id): void
    {
        $store = Store::findOrFail($id);
        $this->editingId = $store->id;
        $this->name = $store->name;
        $this->address = $store->address ?? '';
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
        ]);

        Store::updateOrCreate(
            ['id' => $this->editingId],
            ['name' => $this->name, 'address' => $this->address]
        );

        $this->showModal = false;
        session()->flash('success', 'Data Cabang Toko berhasil disimpan.');
    }

    public function deleteStore(int $id): void
    {
        Store::destroy($id);
        session()->flash('success', 'Cabang Toko berhasil dihapus.');
    }

    public function with(): array
    {
        return [
            'stores' => Store::withCount('users')->get(),
        ];
    }
};
?>

<div class="space-y-6">
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
        <div>
            <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">Master Cabang Toko</h2>
            <p class="text-xs text-slate-500 font-medium">Kelola daftar cabang toko Al-Qisma</p>
        </div>
        <button wire:click="openModal"
                class="py-2.5 px-4 rounded-xl bg-brand-purple hover:bg-brand-purple-dark text-white font-bold text-xs shadow-md shadow-brand-purple/20 transition flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            <span>Tambah Cabang</span>
        </button>
    </div>

    @if(session()->has('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 font-bold text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Mobile Stacked Cards -->
    <div class="md:hidden space-y-3">
        @foreach($stores as $st)
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm space-y-2">
                <div class="flex items-center justify-between">
                    <h3 class="font-extrabold text-slate-900 text-sm">{{ $st->name }}</h3>
                    <span class="text-xs font-bold text-slate-500">{{ $st->users_count }} Pengguna</span>
                </div>
                <p class="text-xs text-slate-600 font-medium">{{ $st->address ?: '-' }}</p>
                <div class="flex gap-2 pt-2 border-t border-slate-100">
                    <button wire:click="editStore({{ $st->id }})" class="py-1 px-3 bg-slate-100 rounded-lg text-xs font-bold text-slate-700">Edit</button>
                    <button wire:click="deleteStore({{ $st->id }})" wire:confirm="Yakin hapus cabang ini?" class="py-1 px-3 bg-rose-50 rounded-lg text-xs font-bold text-rose-600">Hapus</button>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Desktop Table -->
    <div class="hidden md:block bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600 font-bold text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3.5">ID</th>
                    <th class="px-4 py-3.5">Nama Cabang</th>
                    <th class="px-4 py-3.5">Alamat</th>
                    <th class="px-4 py-3.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($stores as $st)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-4 py-3 font-mono font-bold text-slate-400">#{{ $st->id }}</td>
                        <td class="px-4 py-3 font-extrabold text-slate-900">{{ $st->name }}</td>
                        <td class="px-4 py-3 font-medium text-slate-600">{{ $st->address ?: '-' }}</td>
                        <td class="px-4 py-3 text-center space-x-2">
                            <button wire:click="editStore({{ $st->id }})" class="px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs rounded-lg">Edit</button>
                            <button wire:click="deleteStore({{ $st->id }})" wire:confirm="Yakin hapus cabang ini?" class="px-3 py-1 bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs rounded-lg">Hapus</button>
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
                <h3 class="text-lg font-black text-slate-900">{{ $editingId ? 'Edit Cabang Toko' : 'Tambah Cabang Toko' }}</h3>
                <form wire:submit="save" class="space-y-3">
                    <div>
                        <label for="storeNameInput" class="block text-xs font-bold text-slate-700 mb-1">Nama Cabang Toko</label>
                        <input id="storeNameInput" wire:model="name" type="text" required class="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 text-sm focus:ring-2 focus:ring-brand-purple" />
                    </div>
                    <div>
                        <label for="storeAddressInput" class="block text-xs font-bold text-slate-700 mb-1">Alamat Cabang</label>
                        <textarea id="storeAddressInput" wire:model="address" rows="3" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-medium text-slate-900 text-sm focus:ring-2 focus:ring-brand-purple"></textarea>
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
