<?php

namespace App\Livewire\Master;

use App\Models\Category;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Master Kategori - Al-Qisma')]
class Categories extends Component
{
    public string $name = '';

    public ?int $editingId = null;

    public bool $showModal = false;

    public function openModal(): void
    {
        $this->reset(['name', 'editingId']);
        $this->showModal = true;
    }

    public function editCategory(int $id): void
    {
        $category = Category::findOrFail($id);
        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::updateOrCreate(
            ['id' => $this->editingId],
            ['name' => $this->name]
        );

        $this->showModal = false;
        session()->flash('success', 'Kategori Produk berhasil disimpan.');
    }

    public function deleteCategory(int $id): void
    {
        Category::destroy($id);
        session()->flash('success', 'Kategori Produk berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.master.categories', [
            'categories' => Category::withCount('products')->get(),
        ]);
    }
}
