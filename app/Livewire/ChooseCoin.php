<?php

namespace App\Livewire;

use Livewire\Component;
use App\Http\Controllers\BrasilBitcoinController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class ChooseCoin extends Component
{
    public $coins = [], $address, $network, $wallets, $networks = [];

    public function mount()
    {
        $this->networks = [
            'BTC' => 'Bitcoin',
            'ETH' => 'Ethereum',
            'SOL' => 'Solana',
            'TRX' => 'Tron',
            'USDT' => 'Tether',
            'DOGE' => 'Doge',
        ];

        $this->wallets = Auth::user()
            ->wallets() // ou ->wallet se for hasMany
            ->pluck('coin')
            ->toArray();
    }

    public function createWallet()
    {
        $wallet = new BrasilBitcoinController();
        $response = [];
        foreach ($this->coins as $key => $coin) {
            $wallet->createWallet($coin);
            $response[] = $coin;
        }
    }

    public function render()
    {
        return view('livewire.choose-coin');
    }
}
