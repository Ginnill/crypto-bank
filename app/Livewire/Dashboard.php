<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Number;
use Livewire\Attributes\Lazy;

#[Lazy]
class Dashboard extends Component
{

    public $totalBalance, $coinBalance = [], $transactions = [];

    public function mount()
    {
        // Total Balance
        $this->totalBalance = Number::format(Auth::user()->totalBalance->balance ?? 0, precision: 2, locale: 'pt_br');

        // Coin Balance
        $this->coinBalance = Auth::user()->coinBalance->map(function ($coin) {
            return [
                'coin' => $coin->coin,
                'balance' => Number::format($coin->balance, precision: 2, locale: 'pt_br'),
            ];
        })->take(0)->toArray();

        // Transactions
        $this->transactions = Auth::user()->transactions->where('status', '==', 'completed')->map(function ($transaction) {
            return [
                'coin' => $transaction->coin,
                'amount' => Number::format($transaction->amount, precision: 2, locale: 'pt_br'),
                'transaction_type' => $transaction->transaction_type,
                'status' => $transaction->status,
                'updated_at' => $transaction->updated_at->format('H:m'),
            ];
        })->take(10)->toArray();
    }

    public function placeholder(array $params = [])
    {
        return view('livewire.placeholder.skeleton', $params);
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}
