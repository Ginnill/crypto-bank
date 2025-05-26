<?php

namespace App\Livewire;

use Livewire\Component;
use App\Http\Controllers\BrasilBitcoinController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class ChooseCoin extends Component
{
    public $coins = [], $address, $network, $wallets, $networks = [], $coinChains = [], $message, $end;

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

        // Verifica se todas as carteiras já foram criadas usando every
        $allExist = collect($this->networks)
            ->every(function ($chains, $coin) {
                $walletChains = (array) ($this->wallets[$coin] ?? []);
                return collect($chains)
                    ->every(fn($chain) => in_array($chain, $walletChains));
            });

        if ($allExist) {
            $this->reset(['message', 'end']);
            $this->end = "All wallets have already been created.";
        }
    }

    public function placeholder(array $params = [])
    {
        return view('livewire.placeholder.skeleton', $params);
    }

    public function render()
    {
        return view('livewire.choose-coin');
    }
}
