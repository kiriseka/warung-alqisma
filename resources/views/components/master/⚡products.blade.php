<?php

use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('components.layouts.app')] #[Title('Master Katalog Produk - Al-Qisma')] class extends Component
{
    public string $sku = '';

    public string $name = '';

    public string $unit = 'pcs';

    public ?int $category_id = null;

    public ?int $editingId = null;

    public bool $showModal = false;

    public function openModal(): void
    {
        $this->reset(['sku', 'name', 'unit', 'category_id', 'editingId']);
        $this->unit = 'pcs';
        $firstCat = Category::first();
        $this->category_id = $firstCat?->id;
        $this->showModal = true;
    }

    public function editProduct(int $id): void
    {
        $product = Product::findOrFail($id);
        $this->editingId = $product->id;
        $this->sku = $product->sku;
        $this->name = $product->name;
        $this->unit = $product->unit;
        $this->category_id = $product->category_id;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate([
            'category_id' => 'required|exists:categories,id',
            'sku' => 'required|string|max:100|unique:products,sku,'.$this->editingId,
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
        ]);

        Product::updateOrCreate(
            ['id' => $this->editingId],
            [
                'category_id' => $this->category_id,
                'sku' => $this->sku,
                'name' => $this->name,
                'unit' => $this->unit,
            ]
        );

        $this->showModal = false;
        session()->flash('success', 'Produk Master Catalog berhasil disimpan.');
    }

    public function deleteProduct(int $id): void
    {
        Product::destroy($id);
        session()->flash('success', 'Produk Master Catalog berhasil dihapus.');
    }

    public function with(): array
    {
        return [
            'products' => Product::with('category')->get(),
            'categories' => Category::all(),
        ];
    }
};
?>

<div class="space-y-6">
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
        <div>
            <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">Master Katalog Produk</h2>
            <p class="text-xs text-slate-500 font-medium">Kelola katalog master barang terpusat untuk semua cabang</p>
        </div>
        <button wire:click="openModal"
                class="py-2.5 px-4 rounded-xl bg-brand-purple hover:bg-brand-purple-dark text-white font-bold text-xs shadow-md shadow-brand-purple/20 transition flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            <span>Tambah Produk Master</span>
        </button>
    </div>

    @if(session()->has('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 font-bold text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Mobile Stacked Cards -->
    <div class="md:hidden space-y-3">
        @foreach($products as $p)
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm space-y-2">
                <div class="flex items-center justify-between">
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700 uppercase">
                        {{ $p->category->name }}
                    </span>
                    <span class="text-xs font-mono text-slate-400 font-medium">{{ $p->sku }}</span>
                </div>
                <h3 class="font-extrabold text-slate-900 text-sm">{{ $p->name }}</h3>
                <div class="text-xs text-slate-500">Satuan: <span class="font-bold text-slate-800">{{ $p->unit }}</span></div>
                <div class="flex gap-2 pt-2 border-t border-slate-100">
                    <button wire:click="editProduct({{ $p->id }})" class="py-1 px-3 bg-slate-100 rounded-lg text-xs font-bold text-slate-700">Edit</button>
                    <button wire:click="deleteProduct({{ $p->id }})" wire:confirm="Yakin hapus produk master ini?" class="py-1 px-3 bg-rose-50 rounded-lg text-xs font-bold text-rose-600">Hapus</button>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Desktop Table -->
    <div class="hidden md:block bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600 font-bold text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3.5">SKU</th>
                    <th class="px-4 py-3.5">Nama Produk</th>
                    <th class="px-4 py-3.5">Kategori</th>
                    <th class="px-4 py-3.5 text-center">Satuan</th>
                    <th class="px-4 py-3.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($products as $p)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-4 py-3 font-mono font-bold text-slate-600">{{ $p->sku }}</td>
                        <td class="px-4 py-3 font-extrabold text-slate-900">{{ $p->name }}</td>
                        <td class="px-4 py-3 font-bold text-slate-700">{{ $p->category->name }}</td>
                        <td class="px-4 py-3 text-center font-semibold text-slate-600">{{ $p->unit }}</td>
                        <td class="px-4 py-3 text-center space-x-2">
                            <button wire:click="editProduct({{ $p->id }})" class="px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs rounded-lg">Edit</button>
                            <button wire:click="deleteProduct({{ $p->id }})" wire:confirm="Yakin hapus produk master ini?" class="px-3 py-1 bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs rounded-lg">Hapus</button>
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
                <h3 class="text-lg font-black text-slate-900">{{ $editingId ? 'Edit Produk Master' : 'Tambah Produk Master' }}</h3>
                <form wire:submit="save" class="space-y-3">
                    <div>
                        <label for="productCategorySelect" class="block text-xs font-bold text-slate-700 mb-1">Kategori Produk</label>
                        <select id="productCategorySelect" wire:model="category_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold text-slate-800 text-sm">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="productSkuInput" class="block text-xs font-bold text-slate-700 mb-1">Kode SKU Produk</label>
                        <input id="productSkuInput" wire:model="sku" type="text" required class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono font-bold text-slate-900 text-sm focus:ring-2 focus:ring-brand-purple" />
                    </div>

                    <div>
                        <label for="productNameInput" class="block text-xs font-bold text-slate-700 mb-1">Nama Barang</label>
                        <input id="productNameInput" wire:model="name" type="text" required class="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 text-sm focus:ring-2 focus:ring-brand-purple" />
                    </div>

                    <div>
                        <label for="productUnitInput" class="block text-xs font-bold text-slate-700 mb-1">Satuan (pcs, botol, kg, dll)</label>
                        <input id="productUnitInput" wire:model="unit" type="text" required class="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 text-sm focus:ring-2 focus:ring-brand-purple" />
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
