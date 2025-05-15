<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Number;
use App\Http\Controllers\VerifyAccountController;
use Illuminate\Support\Facades\Http;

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
        $userId = Auth::id(); // ou algum identificador único
        $levelName = 'id-and-liveness'; // Defina o nível conforme configurado na Sumsub

        $appToken = config('services.sumsub.token');
        $appSecret = config('services.sumsub.secret');
        $url = 'https://api.sumsub.com/resources/accessTokens';

        $ts = time();
        $body = json_encode([
            'userId' => $userId,
            'levelName' => $levelName,
            'ttlInSecs' => 600,
        ]);

        $signature = hash_hmac('sha256', $ts . 'POST' . '/resources/accessTokens' . $body, $appSecret);

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'X-App-Token' => $appToken,
                'X-App-Access-Sig' => $signature,
                'X-App-Access-Ts' => $ts,
            ])->post($url, json_decode($body, true))->throw();

            if ($response->successful()) {
                $token = $response->json('token');

                // Emite um evento para o JS com o token
                $this->dispatch('sumsub-token', token: $token);
            }
        } catch (\Throwable $th) {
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
