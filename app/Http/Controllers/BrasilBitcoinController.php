<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Rfc4122\UuidV4;

class BrasilBitcoinController extends Controller
{
    protected $apiUrl;
    protected $apiKey;
    protected $accountDocument;

    public function __construct()
    {
        $this->apiUrl = config('services.caas.url');
        $this->apiKey = config('services.caas.api_key');
        $this->accountDocument = config('services.caas.account_document');
    }

    private function client()
    {
        return Http::withHeaders([
            'Authentication' => $this->apiKey,
            'BRBTC-FROM-ACCOUNT' => $this->accountDocument,
        ])->timeout(10);
    }

    public function createWallet($cryptoCoin)
    {
        try {
            $response = $this->client()->get("$this->apiUrl/generateNewCryptoAddress", [
                'coin' => $cryptoCoin,
            ])->throw()->json();


            DB::transaction(function () use ($response) {
                Wallet::create([
                    'user_id' => Auth::user()->id,
                    'coin' => data_get($response, 'data.coin'),
                    'address' => data_get($response, 'data.address') . UuidV4::uuid4(),
                    'network' => data_get($response, 'data.network'),
                    'networkName' => data_get($response, 'data.networkName'),
                ]);
            });

            return $response;
        } catch (RequestException $th) {
            Log::info('Erro ao criar carteira', ['error' => $th->getMessage()]);
            return response()->json(['error' => 'Error create wallet'], 500);
        }
    }

    public function getDeposit($address)
    {
        try {
            $response = $this->client()->post("$this->apiUrl/getUserCryptoDeposits", [
                'address' => $address,
            ])->throw()->json();

            return $response;
        } catch (RequestException $e) {
            Log::error('Erro ao consultar depósitos', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Erro ao consultar depósitos'], 500);
        }
    }

    public function getTradePrice($market = 'BRLBTC', $amount = 0, $side = 'buy')
    {
        try {
            $response = $this->client()->post("$this->apiUrl/getTradePrice", [
                'market' => $market,
                'amount' => $amount,
                'side' => $side,
            ])->throw()->json();

            return $response;
        } catch (RequestException $e) {
            Log::error('Erro ao consultar depósitos', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Erro ao consultar depósitos'], 500);
        }
    }

    public function executeTrade($market = 'BRLBTC', $amount = 0, $side = 'buy', $price = 0)
    {
        try {
            $response = $this->client()->post("$this->apiUrl/executeTrade", [
                'market' => $market,
                'amount' => $amount,
                'side' => $side,
                'price' => $price,
            ])->throw()->json();

            return $response;
        } catch (RequestException $e) {
            Log::error('Erro ao consultar depósitos', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Erro ao consultar depósitos'], 500);
        }
    }

    public function coinInformation($coin)
    {
        try {
            $response = $this->client()->get("$this->apiUrl/coinInformation", [
                'coin' => $coin,
            ])->throw()->json();

            return $response;
        } catch (RequestException $e) {
            Log::error('Erro ao consultar depósitos', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Erro ao consultar depósitos'], 500);
        }
    }

    public function sendCrypto($address, $coin, $amount, $network)
    {
        $user_id = Auth::id();
        try {
            $response = $this->client()->post("$this->apiUrl/sendCrypto", [
                'address' => $address,
                'coin' => $coin,
                'amount' => $amount,
                'network' => $network,
            ])->throw()->json();

            // $wallet = Wallet::where('user_id', $user_id)
            //     ->where('coin', $coin)
            //     ->first();

            // Transaction::create([
            //     'user_id' => $user_id,
            //     'wallet_id' => $wallet?->id,
            //     'type' => 'withdrawal',
            //     'coin' => $coin,
            //     'amount' => $response['data']['amount'],
            //     'fee' => $response['data']['fee'],
            //     'status' => $response['data']['status'],
            //     'tx_hash' => null,
            //     'external_address' => $address,
            // ]);

            return $response;
        } catch (RequestException $e) {
            Log::error('Erro ao enviar cripto', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Erro ao enviar cripto'], 500);
        }
    }

    public function getBalances()
    {
        try {
            $response = $this->client()->get("$this->apiUrl/getUserBalances")->throw()->json();
            return $response;
        } catch (RequestException $e) {
            Log::error('Erro ao consultar saldo', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Erro ao consultar saldo'], 500);
        }
    }
}
