<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Number;

class Transaction extends Component
{
    public $transactions = [];

    public function mount()
    {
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
    public function render()
    {
        return view('livewire.transaction');
    }
}
