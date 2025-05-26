<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{

    public $email, $password, $message;

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($this->email == '' || $this->password == '') {
            $this->message = 'Preencha todos os campos.';
            return;
        }

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            return redirect()->to('/');
        } else {
            $this->message = 'Email ou senha inválidos.';
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->to('/login');
    }

    public function placeholder(array $params = [])
    {
        return view('livewire.placeholder.skeleton', $params);
    }

    public function render()
    {
        return view('livewire.login');
    }
}
