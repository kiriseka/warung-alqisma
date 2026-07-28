<?php

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

new #[Layout('components.layouts.guest')] #[Title('Login - Al-Qisma POS')] class extends Component
{
    #[Validate('required|email')]
    public string $email = '';

    #[Validate('required')]
    public string $password = '';

    public bool $remember = false;

    public function login(): void
    {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            session()->regenerate();

            $user = Auth::user();
            if ($user->isKasir()) {
                $this->redirectRoute('pos', navigate: true);
                return;
            }

            $this->redirectRoute('pos', navigate: true);
            return;
        }

        $this->addError('email', 'Email atau password yang Anda masukkan salah.');
    }
};
?>

<div class="min-h-screen bg-slate-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center px-4">
        <!-- Logo / Icon Header -->
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-tr from-brand-purple-dark to-brand-purple text-white shadow-lg shadow-brand-purple/30 mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
        </div>
        <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Warung Al-Qisma</h2>
        <p class="mt-2 text-sm text-slate-600 font-medium">Sistem Point of Sales & Manajemen Stok Cabang</p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md px-4 sm:px-0">
        <div class="bg-white py-8 px-6 shadow-xl rounded-2xl border border-slate-100 sm:px-10">
            <form wire:submit="login" class="space-y-6">
                @if (session()->has('error'))
                    <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700">Alamat Email</label>
                    <div class="mt-2 relative">
                        <input wire:model="email" id="email" type="email" autocomplete="email" required
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-brand-purple focus:border-brand-purple transition duration-200 text-slate-800 text-sm placeholder-slate-400"
                               placeholder="nama@alqisma.com" />
                    </div>
                    @error('email')
                        <p class="mt-2 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                    <div class="mt-2 relative">
                        <input wire:model="password" id="password" type="password" autocomplete="current-password" required
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-brand-purple focus:border-brand-purple transition duration-200 text-slate-800 text-sm placeholder-slate-400"
                               placeholder="••••••••" />
                    </div>
                    @error('password')
                        <p class="mt-2 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input wire:model="remember" id="remember" type="checkbox"
                               class="h-4 w-4 rounded border-slate-300 text-brand-purple focus:ring-brand-purple transition" />
                        <label for="remember" class="ml-2 block text-sm text-slate-600">Ingat Saya</label>
                    </div>
                </div>

                <div>
                    <button type="submit"
                            class="w-full py-3.5 px-4 rounded-xl bg-brand-purple hover:bg-brand-purple-dark text-white font-bold text-base shadow-lg shadow-brand-purple/30 hover:shadow-brand-purple/50 active:scale-[0.98] transition-all duration-200 flex items-center justify-center gap-2">
                        <svg wire:loading wire:target="login" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Masuk ke Akun</span>
                    </button>
                </div>
            </form>

            <div class="mt-8 border-t border-slate-100 pt-6">
                <p class="text-xs text-center text-slate-600 leading-relaxed">
                    Demo Accounts:<br>
                    <span class="font-mono text-slate-700">superadmin@alqisma.com</span> | <span class="font-mono text-slate-700">supervisor@alqisma.com</span> | <span class="font-mono text-slate-700">kasir1@alqisma.com</span><br>
                    Password: <span class="font-mono text-slate-700">password</span>
                </p>
            </div>
        </div>
    </div>
</div>