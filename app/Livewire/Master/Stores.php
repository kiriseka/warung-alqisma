<?php

namespace App\Livewire\Master;

use App\Models\Store;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Master Cabang Toko - Al-Qisma')]
class Stores extends Component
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

    public function render()
    {
        return view('livewire.master.stores', [
            'stores' => Store::withCount('users')->get(),
        ]);
    }
}
