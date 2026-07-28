<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.guest')]
#[Title('Login - Al-Qisma POS')]
class Login extends Component
{
    public string $loginId = '';

    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    public function login(): mixed
    {
        $input = trim($this->loginId ?: $this->email);

        if (empty($input)) {
            $this->addError('loginId', 'Email atau username wajib diisi.');
            $this->addError('email', 'Email atau username wajib diisi.');

            return null;
        }

        if (empty($this->password)) {
            $this->addError('password', 'Kata sandi wajib diisi.');

            return null;
        }

        $fieldType = filter_var($input, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$fieldType => $input, 'password' => $this->password], $this->remember)) {
            session()->regenerate();

            return redirect()->route('pos');
        }

        $this->addError('loginId', 'Email/Username atau password yang Anda masukkan salah.');
        $this->addError('email', 'Email/Username atau password yang Anda masukkan salah.');

        return null;
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
