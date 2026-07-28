<?php

namespace App\Livewire\Master;

use App\Models\Store;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Master Pengguna & Role - Al-Qisma')]
class Users extends Component
{
    public string $name = '';

    public string $username = '';

    public string $email = '';

    public string $password = '';

    public string $role = 'kasir';

    public ?int $store_id = null;

    public ?int $editingId = null;

    public bool $showModal = false;

    public function openModal(): void
    {
        $this->reset(['name', 'username', 'email', 'password', 'role', 'store_id', 'editingId']);
        $this->role = 'kasir';
        $this->showModal = true;
    }

    public function editUser(int $id): void
    {
        $user = User::findOrFail($id);
        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->username = $user->username ?? '';
        $this->email = $user->email;
        $this->password = '';
        $this->role = $user->role;
        $this->store_id = $user->store_id;
        $this->showModal = true;
    }

    public function save(): void
    {
        $rules = [
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|max:255|unique:users,username,'.$this->editingId,
            'email' => 'required|email|unique:users,email,'.$this->editingId,
            'role' => 'required|in:super_admin,supervisor,kasir',
            'store_id' => 'nullable|exists:stores,id',
        ];

        if (! $this->editingId) {
            $rules['password'] = 'required|min:6';
        }

        $this->validate($rules);

        $data = [
            'name' => $this->name,
            'username' => $this->username ?: null,
            'email' => $this->email,
            'role' => $this->role,
            'store_id' => $this->role === 'kasir' ? $this->store_id : null,
        ];

        if (! empty($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        User::updateOrCreate(
            ['id' => $this->editingId],
            $data
        );

        $this->showModal = false;
        session()->flash('success', 'Data Pengguna berhasil disimpan.');
    }

    public function deleteUser(int $id): void
    {
        if (Auth::id() === $id) {
            session()->flash('error', 'Anda tidak dapat menghapus akun Anda sendiri.');

            return;
        }

        User::destroy($id);
        session()->flash('success', 'Pengguna berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.master.users', [
            'users' => User::with('store')->get(),
            'stores' => Store::all(),
        ]);
    }
}
