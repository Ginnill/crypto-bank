<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Http\Controllers\BrasilBitcoinController;

class Deposit extends Component
{
    public $amount, $market, $side, $price, $priceNoMarkup, $cryptoAmount, $message;

    public function deposit()
    {
        $response = $this->getTradePrice();
        $this->price = $response['price'];
        $this->priceNoMarkup = $response['priceWithoutMarkup'];
        $this->cryptoAmount = $response['cryptoAmount'];
    }


    public function updating($property)
    {
        if ($property == 'amount' || $property == 'market' || $property == 'side') {
            $this->deposit();
        }
    }

    public function getTradePrice()
    {
        $controller = new BrasilBitcoinController();
        $response = $controller->getTradePrice($this->market, $this->amount, $this->side);
        return $response;
    }

    public function render()
    {
        return view('livewire.deposit');
    }
}
