<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Transaction;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class WebhookPixController extends Controller
{
    public function handle(Request $request)
    {
        $data = $request->input('data');
        $type = $request->input('type');

        // Só processe se for RECEIVE e LIQUIDATED
        if ($type === 'RECEIVE' && ($data['status'] ?? null) === 'LIQUIDATED') {

            $txId = $data['txId'] ?? null;          // Identificador único (sua referência)
            $endToEndId = $data['endToEndId'] ?? null; // ID Pix Banco Central
            $amount = $data['payment']['amount'] ?? 0;

            // Validação: você pode conferir se já registrou esse Pix antes (idempotency)
            $transaction = Transaction::where('hash', $txId)->exists();

            if (!$transaction)
                return response()->json(['transaction not exists' => true], 404);

            Transaction::where('hash', $txId)->update([
                'status' => 'completed',
                'hash' => $endToEndId,
            ]);

            Log::info('Pix já registrado, atualizado!', [
                'txId' => $txId,
                'endToEndId' => $endToEndId,
                'amount' => $amount
            ]);

            $chashoutResponse = $this->cashoutPix($amount);

            if ($chashoutResponse == 'error') {
                Log::info('error create cashout');
                return response()->json(['error create cashout' => true], 400);
            }


            return response()->json(['success' => true]);
        }

        if ($type === 'TRANSFER' && ($data['status'] ?? null) === 'LIQUIDATED')
            return response()->json(['success' => true]);

        // Qualquer outro evento, apenas registre
        Log::info('Webhook Pix recebido mas não processado!', $request->all());
        return response()->json(['received but not processed' => true], 400);
    }

    private function getAuth()
    {
        $url = config('services.onz.cashout_oauth_url');;

        try {
            $response = Http::withOptions($this->certHeader())
                ->asForm()->post($url, [
                    'client_id' => config('services.onz.cashout_id'),
                    'client_secret' => config('services.onz.cashout_secret'),
                    'grant_type' => 'client_credentials',
                    // 'scope'         => 'pix.write pix.read',
                ])->throw()->json();

            return $response ?? null;
        } catch (RequestException $e) {
            Log::info('Error getting access token: ' . $e->getMessage());
            return $e->getCode(); // Retorna 401 se não autorizado
        }
    }

    private function certHeader()
    {
        $path = 'certs/cachout/';

        return [
            'cert' => storage_path($path . 'ECOMOVI_2.crt'), // crtPath
            'ssl_key' => storage_path($path . 'ECOMOVI_2.key'), // keyPath
            'verify' => false, // disable ssl
        ];
    }

    private function cashoutPix($amount = 0)
    {
        $cashoutToken = $this->getAuth();

        if (blank(data_get($cashoutToken, 'access_token'))) {
            Log::info('Unauthorized access. Please check your credentials.', [$cashoutToken]);
            return;
        }

        $cashoutToken = data_get($cashoutToken, 'access_token');

        $cashoutInvoice = [
            "pixKey" => config('services.onz.pix_trade'),
            "payment" => [
                "currency" => "BRL",
                "amount" => $amount
            ],
        ];

        try {
            Http::withToken($cashoutToken)
                ->withHeaders([
                    'x-idempotency-key' => (string)Str::uuid(),
                    'Content-Type: application/json', // Define o tipo de conteúdo como JSON
                ])
                ->withOptions($this->certHeader())
                ->post(config('services.onz.cashout_url'), $cashoutInvoice)
                ->throw()->json();

            Log::info('Cashout completed');

            return 'success';
        } catch (RequestException $e) {
            Log::info('Cashout failed', [$e->getMessage()]);
            return 'error';
        }
    }
}
