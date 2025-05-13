<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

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

    public function createUserWithWallet(Request $request)
    {
        $request->validate([
            'coin' => 'required|string',
        ]);

        return DB::transaction(function () use ($request) {
            $response = $this->client()->post("{$this->apiUrl}/generateNewCryptoAddress", [
                'coin' => $request->coin,
            ])->throw()->json();

            if (!($response['success'] ?? false)) {
                throw new \Exception('Erro ao criar carteira CaaS');
            }

            $wallet = Wallet::create([
                'user_id' => Auth::user()->id,
                'coin' => $response['data']['coin'],
                'address' => $response['data']['address'],
                'network' => $response['data']['network'],
            ]);

            return response()->json(['user' => Auth::user()->name, 'wallet' => $wallet], 201);
        });
    }

    public function getDeposit(Request $request)
    {
        $request->validate(['address' => 'required|string']);

        try {
            $response = $this->client()->post("{$this->apiUrl}/getUserCryptoDeposits", [
                'address' => $request->address,
            ])->throw();

            return response()->json($response->json());
        } catch (RequestException $e) {
            Log::error('Erro ao consultar depósitos', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Erro ao consultar depósitos'], 500);
        }
    }

    public function sendCrypto(Request $request)
    {
        $request->validate([
            'coin' => 'required|string',
            'amount' => 'required|numeric|min:0.00000001',
            'address' => 'required|string',
            'network' => 'required|string',
        ]);

        try {
            $response = $this->client()->post("{$this->apiUrl}/sendCrypto", [
                'coin' => $request->coin,
                'amount' => $request->amount,
                'address' => $request->address,
                'network' => $request->network,
            ])->throw()->json();

            if (!($response['success'] ?? false)) {
                return response()->json(['error' => 'Envio falhou'], 400);
            }

            $wallet = Wallet::where('user_id', $request->user_id)
                ->where('coin', $request->coin)
                ->first();

            Transaction::create([
                'user_id' => $request->user_id,
                'wallet_id' => $wallet?->id,
                'type' => 'withdrawal',
                'coin' => $request->coin,
                'amount' => $response['data']['amount'],
                'fee' => $response['data']['fee'],
                'status' => $response['data']['status'],
                'tx_hash' => null,
                'external_address' => $request->address,
            ]);

            return response()->json(['success' => true, 'message' => 'Saque registrado.']);
        } catch (RequestException $e) {
            Log::error('Erro ao enviar cripto', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Erro ao enviar cripto'], 500);
        }
    }

    public function getBalances()
    {
        try {
            $response = $this->client()->get("{$this->apiUrl}/getUserBalances")->throw();
            return response()->json($response->json());
        } catch (RequestException $e) {
            Log::error('Erro ao consultar saldo', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Erro ao consultar saldo'], 500);
        }
    }
}
