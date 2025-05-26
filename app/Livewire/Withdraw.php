<?php

namespace App\Livewire;

use Livewire\Component;
use App\Http\Controllers\BrasilBitcoinController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Number;
use Illuminate\Support\Facades\DB;

class Withdraw extends Component
{
    public $coin, $address, $network, $amount, $balance, $wallets, $fee, $networkName = [], $message, $error;

    public function mount()
    {
        $this->wallets = Auth::user()->wallets->unique('coin')
            ->map(function ($wallet) {
                return [
                    'coin' => $wallet->coin,
                ];
            });
    }

    public function updating($property, $value)
    {
        if ($property == 'coin' || $property == 'address' || $property == 'network' || $property == 'amount') {
            $this->{$property} = $value;
        }

        if ($property == 'coin') {
            $this->reset(['network', 'fee']);
            $this->networkName = Auth::user()->wallets
                ->where('coin', $value)->map(function ($wallet) {
                    return [
                        'network' => $wallet->network,
                        'networkName' => $wallet->networkName,
                    ];
                });

            $this->balance = Auth::user()->coinBalance
                ->where('coin', $value)->map(function ($coin) {
                    return [
                        'balance' => $coin->balance,
                    ];
                })->first();

            $this->balance = data_get($this->balance, 'balance', 0);
        }

        if ($property == 'network') {
            $this->coinInformation();
        }
    }

    public function withdraw()
    {

        if (bccomp((string) $this->amount, (string) $this->fee) <= 0) {
            $this->reset(['message', 'error']);
            $this->error = 'Valor menor que a taxa de retirada';
            return;
        }

        $response = $this->sendCrypto();

        if ($this->balance < ($this->amount + $this->fee)) {
            $this->reset(['message', 'error']);
            $this->error = 'Insufficient balance';
            return;
        }

        if ($response == "Endereço inválido.") {
            $this->reset(['message', 'error']);
            return $this->error = 'Invalid address';
        }

        if (data_get($response, 'success')) {
            $this->message = 'Crypto sent successfully!';
        } else {
            $this->message = 'Error sending crypto';
        }


        DB::transaction(function () use ($response) {
            Auth::user()->transactions()->create([
                'coin' => data_get($response, 'data.coin'),
                'address' => data_get($response, 'data.address'),
                'network' => data_get($response, 'data.network'),
                'amount' => data_get($response, 'data.amount'),
                'status' => data_get($response, 'data.status'),
                'fee' => data_get($response, 'data.fee'),
                'transaction_id' => data_get($response, 'data.id'),
                'transaction_type' => 'debit',
            ]);
        });
    }

    public function sendCrypto()
    {
        $controller = new BrasilBitcoinController();
        $response = $controller->sendCrypto($this->address, $this->coin, $this->amount, $this->network);

        return $response;
    }

    public function coinInformation()
    {
        $controller = new BrasilBitcoinController();
        $response = $controller->coinInformation($this->coin);
        // Busca a fee da rede correta
        $networks = data_get($response, 'data.networks', []);

        $selected = collect($networks)->firstWhere('network', $this->network);

        $this->fee = data_get($selected, 'withdrawFee', 0);
    }

    public function placeholder(array $params = [])
    {
        return view('livewire.placeholder.skeleton', $params);
    }

    public function render()
    {
        return view('livewire.withdraw');
    }
}
