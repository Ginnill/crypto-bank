<?php

namespace App\Livewire;

use Livewire\Component;
use App\Http\Controllers\BrasilBitcoinController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class ChooseCoin extends Component
{
    public $coins = [], $address, $network, $wallets, $networks = [], $coinChains = [], $message;

    public function mount()
    {
        $this->networks = [
            'BTC' => ['btc'],
            'ETH' => ['eth'],
            'SOL' => ['sol'],
            'TRX' => ['trx'],
            'USDT' => ['eth', 'trx', 'matic'],
            'DOGE' => ['doge'],
        ];

        $this->getWallets();
    }

    public function createWallet()
    {
        $wallet = new BrasilBitcoinController();
        $response = [];

        foreach ($this->coins as $item) {
            // Separar "btc:btc" em ['btc', 'btc']
            [$coin, $network] = explode(':', $item);

            $wallet->createWallet($coin, $network); // passa os dois valores corretamente
            $response[] = ['coin' => $coin, 'network' => $network];
        }

        $this->message = 'Wallets created successfully';
        $this->reset('coins');

        $this->getWallets();
    }

    public function getWallets()
    {
        $this->wallets = Auth::user()
            ->wallets() // ou ->wallet se for hasMany
            ->get() // Traga todos os dados
            ->groupBy('coin') // Agrupe por 'coin'
            ->map(function ($group) {
                return $group->pluck('network'); // Pluck apenas o 'network' dentro de cada grupo
            })
            ->toArray();
    }

    public function render()
    {
        return view('livewire.choose-coin');
    }
}
