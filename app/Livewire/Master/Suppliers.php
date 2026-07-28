<?php

namespace App\Livewire\Master;

use App\Models\Store;
use App\Models\Supplier;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Master Supplier - Al-Qisma')]
class Suppliers extends Component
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

    public function render()
    {
        return view('livewire.master.suppliers', [
            'suppliers' => Supplier::with('store')->get(),
            'stores' => Store::all(),
        ]);
    }
}
