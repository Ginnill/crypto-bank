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
