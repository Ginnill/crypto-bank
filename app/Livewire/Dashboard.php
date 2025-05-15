<?php

namespace App\Livewire;

use Illuminate\Http\Client\RequestException;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Number;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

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
        })->toArray();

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

    public function verify()
    {
        $userId = Auth::id();
        $user = Auth::user();
        $levelName = 'id-and-liveness'; // Defina o nível conforme configurado na Sumsub
        $url = 'https://api.sumsub.com/resources/accessTokens/sdk';

        $data = json_encode([
            "applicantIdentifiers" => [
                "email" => $user->email,
                "phone" => $user->phone,
            ],
            "ttlInSecs" => 600,
            "userId" => $userId,
            "levelName" => $levelName,
            "externalActionId" => $userId,
        ]);

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->withBody($data, 'application/json')->post($url)->throw()->json();

            $this->dispatch('sumsubtoken', token: $response);
        } catch (RequestException $th) {
            // dd([$th->response->json(), $userId, $user->email, $user->phone]);
            Session::flash('error', 'An error occurred');
            info('Error in Sumsub API', [
                'user_id' => $userId,
                'email' => $user->email,
                'phone' => $user->phone,
                'error' => $th->getMessage(),
            ]);
            return response()->json(['error' => 'An error occurred: ' . $th->getMessage()], 500);
        }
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
