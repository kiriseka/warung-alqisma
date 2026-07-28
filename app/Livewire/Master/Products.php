<?php

namespace App\Livewire\Master;

use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Master Katalog Produk - Al-Qisma')]
class Products extends Component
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

    public function render()
    {
        return view('livewire.master.products', [
            'products' => Product::with('category')->get(),
            'categories' => Category::all(),
        ]);
    }
}
