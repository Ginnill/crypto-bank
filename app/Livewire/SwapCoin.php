<?php

namespace App\Livewire;

use Livewire\Component;

class SwapCoin extends Component
{
    public $sendCoin, $getCoin, $sendPrice, $getPrice, $message;

    public function swap()
    {
        $this->validate([
            'sendCoin' => 'required|string',
            'getCoin' => 'required|string',
            'sendPrice' => 'required|numeric|min:0',
            'getPrice' => 'required|numeric|min:0',
        ]);

        if (blank($this->sendCoin) || blank($this->getCoin) || blank($this->sendPrice) || blank($this->getPrice)) {
            $this->message = 'Preencha todos os campos.';
            return;
        }

        if ($this->sendCoin === $this->getCoin) {
            $this->message = 'Você não pode depositar a mesma moeda.';
            return;
        }

        // Aqui você pode adicionar a lógica para processar o depósito
        $this->message = 'Depósito realizado com sucesso!';
    }

    public function placeholder(array $params = [])
    {
        return view('livewire.placeholder.skeleton', $params);
    }

    public function render()
    {
        return view('livewire.swap-coin');
    }
}
