<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Http\Controllers\BrasilBitcoinController;
use Illuminate\Support\Number;

class Deposit extends Component
{
    public $amount,
        $market,
        $side = 'buy',
        $price,
        $priceNoMarkup,
        $cryptoAmount,
        $wallets = [],
        $userCryptoBalance = 0,
        $message;

    public function mount()
    {
        $this->wallets = Auth::user()->wallets->map(function ($coin) {
            return [
                'coin' => $coin->coin,
            ];
        })->toArray();
    }

    public function deposit()
    {
        $response = $this->getTradePrice();
        $this->priceNoMarkup = data_get($response, 'priceWithoutMarkup');
        $this->cryptoAmount = data_get($response, 'amount');
        $this->price = data_get($response, 'price');
    }

    public function executeTrade()
    {
        if ($this->amount === null || $this->market <= 0) {
            $this->message = 'Please enter a valid amount and market';
            return;
        }
        $editMarket = str_replace('BRL', '', $this->market);
        $controller = new BrasilBitcoinController();

        if ($this->userCryptoBalance < $this->amount) {
            $this->message = 'Insufficient balance';
            return;
        }

        $this->deposit();
        $response = $controller->executeTrade($editMarket . 'BRL', $this->cryptoAmount, $this->side, $this->price);

        if (data_get($response, 'success')) {
            $this->message = 'Trade executed successfully!';
        } else {
            $this->message = 'Error executing trade';
        }
    }


    public function updating($property, $value)
    {
        if ($property == 'amount' || $property == 'market' || $property == 'side') {
            $this->{$property} = $value;
            if ($this->amount !== null) {
                $this->deposit();
            } else {
                $this->coinInformation();
            }
        }

        // if ($property == 'market') {
        //     $editMarket = str_replace('BRL', '', $this->market);
        //     $getCoin = Auth::user()->coinBalance->where('coin', $editMarket)->first();
        //     $this->userCryptoBalance = data_get($getCoin, 'balance', 0);
        // }
    }

    public function getTradePrice()
    {
        $controller = new BrasilBitcoinController();
        $response = $controller->getTradePrice($this->market, $this->amount, $this->side);
        return $response;
    }

    public function coinInformation()
    {
        $controller = new BrasilBitcoinController();
        $response = $controller->coinInformation(str_replace('BRL', '', $this->market));
        $this->price = Number::format(data_get($response, 'data.lastPrice'), precision: 5, locale: 'pt-BR');
    }

    public function render()
    {
        return view('livewire.deposit');
    }
}
