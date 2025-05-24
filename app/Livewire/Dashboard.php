<?php

namespace App\Livewire;

use Illuminate\Http\Client\RequestException;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Number;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use App\Models\Account as AccountModel;
use Livewire\Attributes\On;

class Dashboard extends Component
{

    public $totalBalance, $coinBalance = [], $transactions = [], $wallets = [];
    public $appToken, $secretKey, $iframeOn = false;

    public function mount()
    {

        $this->appToken = config('services.sumsub.token');
        $this->secretKey = config('services.sumsub.secret');

        // Total Balance
        $this->totalBalance = Number::format(Auth::user()->totalBalance->balance ?? 0, precision: 2, locale: 'pt_br');

        $this->wallets = Auth::user()->wallets->map(function ($coin) {
            return [
                'coin' => $coin->coin,
                'network' => $coin->network,
            ];
        })->toArray();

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

        AccountModel::firstOrCreate(['user_id' => Auth::id()]);

        // fillProfile

        $userId = Auth::id();
        $user = Auth::user();
        $ts = time();

        $checkUpUser = $this->checkUserVerifyExists($userId, $ts);

        if ($user->account->status == strtolower('GREEN')) {
            $this->fillProfile($checkUpUser, $user);
        }
    }

    #[On('get-new-access-token')]
    public function verify()
    {
        $userId = Auth::id();
        $user = Auth::user();
        $levelName = 'id-and-liveness'; // Defina o nível conforme configurado na Sumsub
        $url = 'https://api.sumsub.com/resources/accessTokens/sdk';
        $ts = time();

        $checkUpUser = $this->checkUserVerifyExists($userId, $ts);

        $checkupStatusReview = data_get($checkUpUser, 'review.reviewResult');

        if ($checkupStatusReview == strtolower('GREEN')) {
            $user->account->update([
                'status' => strtolower($checkupStatusReview['reviewAnswer']),
                'review_status' => 'completed'
            ]);

            $this->fillProfile($checkUpUser, $user);

            return redirect()->route('dashboard');
        }

        $data = json_encode([
            "applicantIdentifiers" => [
                "email" => $user->email,
                "phone" => $user->phone,
            ],
            "ttlInSecs" => 600,
            "userId" => $userId,
            "levelName" => $levelName,
            // "externalActionId" => $userId,
        ]);

        $dataSign = hash_hmac('sha256', $ts . 'POST' . '/resources/accessTokens/sdk' . $data, $this->secretKey);

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'X-App-Token' => $this->appToken,
                'X-App-Access-Sig' => $dataSign,
                'X-App-Access-Ts' => (string) $ts,
            ])->withBody($data, 'application/json')->post($url)->throw()->json();

            $this->iframeOn = true;
            $this->dispatch('sumsubtoken', token: $response);
        } catch (RequestException $th) {
            Session::flash('error', 'An error occurred');
            info('Error in Sumsub API #123501', [
                'user_id' => $userId,
                'email' => $user->email,
                'phone' => $user->phone,
                'error' => $th->getMessage(),
            ]);

            return response()->json(['error' => 'An error occurred: ' . $th->getMessage()], 500);
        }
    }

    public function checkUserVerifyExists($userId, $ts)
    {
        $getUrl = "https://api.sumsub.com/resources/applicants/-;externalUserId=$userId/one";
        $dataSign = hash_hmac('sha256', $ts . 'GET' . "/resources/applicants/-;externalUserId=$userId/one", $this->secretKey);

        try {
            $response = Http::withHeaders([
                'X-App-Token' => $this->appToken,
                'X-App-Access-Sig' => $dataSign,
                'X-App-Access-Ts' => (string) $ts,
                'accept' => 'application/json',
            ])->get($getUrl)->throw()->json();

            return $response;
        } catch (RequestException $th) {
            Session::flash('error', 'An error occurred');
            info('Error in checkup #234789', [
                'user_id' => $userId,
                'error' => $th->getMessage(),
            ]);

            return response()->json(['error' => 'An error occurred: ' . $th->getMessage()], 500);
        }
    }

    public function fillProfile($response, $user)
    {
        $address = data_get($response, 'info.addresses.0');
        $idDocs = data_get($response, 'info.idDocs.0');

        $user->update([
            'address' => data_get($address, 'street'),
            'city' => data_get($address, 'town'),
            'state' => data_get($address, 'state'),
            'country' => data_get($address, 'country'),
            'postal_code' => data_get($address, 'postCode'),
        ]);

        match (data_get($idDocs, 'idDocType')) {
            'ID_CARD' => $user->update(['card_id' => data_get($idDocs, 'number')]),
            'PASSPORT' => $user->update(['passport_id' => data_get($idDocs, 'number')]),
            'DRIVERS' => $user->update(['driver_license' => data_get($idDocs, 'number')]),
            default => null,
        };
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
