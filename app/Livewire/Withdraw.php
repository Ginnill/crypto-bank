<?php

namespace App\Livewire;

use Livewire\Component;

class Withdraw extends Component
{
    public $coin, $address, $network, $amount, $message;

    public function withdraw()
    {
        $this->validate([
            'coin' => 'required|string',
            'address' => 'required|string',
            'network' => 'required|string',
            'amount' => 'required|numeric|min:0.0001',
        ]);

        if ($this->coin == '' || $this->address == '' || $this->network == '' || $this->amount == '') {
            $this->message = 'Preencha todos os campos.';
            return;
        }

        // Aqui você pode adicionar a lógica para processar o saque

        $this->message = 'Saque realizado com sucesso!';
    }

    public function render()
    {
        return view('livewire.withdraw');
    }
}
