<?php

namespace App\Livewire;

use Livewire\Component;

class Deposit extends Component
{
    public $wallet, $address, $message;

    public function deposit()
    {
        $this->validate([
            'wallet' => 'required|string',
            'network' => 'required|string',
        ]);

        if ($this->wallet == '' || $this->address == '' || $this->amount == '') {
            $this->message = 'Preencha todos os campos.';
            return;
        }

        // Aqui você pode adicionar a lógica para processar o depósito
        $this->message = 'Depósito realizado com sucesso!';
    }

    public function render()
    {
        return view('livewire.deposit');
    }
}
