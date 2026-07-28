<?php

use App\Models\Store;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('components.layouts.app')] #[Title('Master Pengguna & Role - Al-Qisma')] class extends Component
{
    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $role = 'kasir';

    public ?int $store_id = null;

    public ?int $editingId = null;

    public bool $showModal = false;

    public function openModal(): void
    {
        $this->reset(['name', 'email', 'password', 'role', 'store_id', 'editingId']);
        $this->role = 'kasir';
        $this->showModal = true;
    }

    public function editUser(int $id): void
    {
        $user = User::findOrFail($id);
        $this->editingId = $user->id;
        $this->name = $user->name;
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

    public function with(): array
    {
        return [
            'users' => User::with('store')->get(),
            'stores' => Store::all(),
        ];
    }
};
?>

<div class="space-y-6">
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
        <div>
            <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">Master Pengguna & Role</h2>
            <p class="text-xs text-slate-500 font-medium">Kelola akun pengguna, hak akses role, dan penugasan cabang</p>
        </div>
        <button wire:click="openModal"
                class="py-2.5 px-4 rounded-xl bg-brand-purple hover:bg-brand-purple-dark text-white font-bold text-xs shadow-md shadow-brand-purple/20 transition flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            <span>Tambah Pengguna</span>
        </button>
    </div>

    @if(session()->has('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 font-bold text-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session()->has('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 font-bold text-sm">
            {{ session('error') }}
        </div>
    @endif

    <!-- Mobile Stacked Cards -->
    <div class="md:hidden space-y-3">
        @foreach($users as $u)
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm space-y-2">
                <div class="flex items-center justify-between">
                    <h3 class="font-extrabold text-slate-900 text-sm">{{ $u->name }}</h3>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-100 text-slate-700">
                        {{ $u->role }}
                    </span>
                </div>
                <div class="text-xs text-slate-500 font-mono">{{ $u->email }}</div>
                <div class="text-xs font-bold text-brand-purple-dark">
                    Cabang: {{ $u->store ? $u->store->name : 'Semua Cabang / Global' }}
                </div>
                <div class="flex gap-2 pt-2 border-t border-slate-100">
                    <button wire:click="editUser({{ $u->id }})" class="py-1 px-3 bg-slate-100 rounded-lg text-xs font-bold text-slate-700">Edit</button>
                    <button wire:click="deleteUser({{ $u->id }})" wire:confirm="Yakin hapus pengguna ini?" class="py-1 px-3 bg-rose-50 rounded-lg text-xs font-bold text-rose-600">Hapus</button>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Desktop Table -->
    <div class="hidden md:block bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600 font-bold text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3.5">Pengguna</th>
                    <th class="px-4 py-3.5">Email</th>
                    <th class="px-4 py-3.5">Role</th>
                    <th class="px-4 py-3.5">Penugasan Cabang</th>
                    <th class="px-4 py-3.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $u)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-4 py-3 font-extrabold text-slate-900">{{ $u->name }}</td>
                        <td class="px-4 py-3 font-mono text-slate-600">{{ $u->email }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold capitalize bg-brand-purple-light text-brand-purple-dark">
                                {{ $u->role }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-bold text-slate-700">
                            {{ $u->store ? $u->store->name : '-' }}
                        </td>
                        <td class="px-4 py-3 text-center space-x-2">
                            <button wire:click="editUser({{ $u->id }})" class="px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs rounded-lg">Edit</button>
                            <button wire:click="deleteUser({{ $u->id }})" wire:confirm="Yakin hapus pengguna ini?" class="px-3 py-1 bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs rounded-lg">Hapus</button>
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
                <h3 class="text-lg font-black text-slate-900">{{ $editingId ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h3>
                <form wire:submit="save" class="space-y-3">
                    <div>
                        <label for="userNameInput" class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                        <input id="userNameInput" wire:model="name" type="text" required class="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 text-sm focus:ring-2 focus:ring-brand-purple" />
                    </div>

                    <div>
                        <label for="userEmailInput" class="block text-xs font-bold text-slate-700 mb-1">Email Login</label>
                        <input id="userEmailInput" wire:model="email" type="email" required class="w-full px-3 py-2 rounded-xl border border-slate-300 font-medium text-slate-900 text-sm focus:ring-2 focus:ring-brand-purple" />
                    </div>

                    <div>
                        <label for="userPasswordInput" class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi {{ $editingId ? '(Kosongkan jika tidak diubah)' : '' }}</label>
                        <input id="userPasswordInput" wire:model="password" type="password" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-medium text-slate-900 text-sm focus:ring-2 focus:ring-brand-purple" />
                    </div>

                    <div>
                        <label for="userRoleSelect" class="block text-xs font-bold text-slate-700 mb-1">Role Pengguna</label>
                        <select id="userRoleSelect" wire:model.live="role" required class="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold text-slate-800 text-sm">
                            <option value="kasir">Kasir</option>
                            <option value="supervisor">Supervisor</option>
                            <option value="super_admin">Super Admin</option>
                        </select>
                    </div>

                    @if($role === 'kasir')
                        <div>
                            <label for="userStoreSelect" class="block text-xs font-bold text-slate-700 mb-1">Penugasan Cabang Toko</label>
                            <select id="userStoreSelect" wire:model="store_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold text-slate-800 text-sm">
                                <option value="">-- Pilih Cabang --</option>
                                @foreach($stores as $st)
                                    <option value="{{ $st->id }}">{{ $st->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="flex gap-2 pt-2">
                        <button type="button" wire:click="$set('showModal', false)" class="flex-1 py-2.5 rounded-xl border border-slate-300 font-bold text-xs text-slate-600 hover:bg-slate-100">Batal</button>
                        <button type="submit" class="flex-1 py-2.5 rounded-xl bg-brand-purple text-white font-bold text-xs hover:bg-brand-purple-dark shadow-md">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
