<?php

namespace App\Livewire;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

use Livewire\Component;

class PixRecharge extends Component
{
    public $amount; // Valor da recarga em reais
    public $qrCodeImage;
    public $error;
    public $success;

    public function getAuth()
    {
        try {
            $response = Http::asForm()->post('https://api.qrcodes-h.sulcredi.coop.br/oauth/token', [
                'grant_type'    => 'client_credentials',
                'client_id'     => config('services.onz.client_id'),
                'client_secret' => config('services.onz.client_secret'),
                'scope'         => 'cob.write cob.read', // Ou outros escopos necessários
            ])->throw()->json();

            return $response['access_token'] ?? null;
        } catch (RequestException $e) {
            Log::info('Erro ao obter token de acesso: ' . $e->getMessage());
            return response()->json([
                'error' => 'Erro ao obter token de acesso: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function generateQrCode()
    {
        $this->reset(['qrCodeImage', 'error', 'success']);

        // Validação simples
        $this->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $accessToken = $this->getAuth();

        try {
            Http::withToken($accessToken)
                ->post('https://api.qrcodes-h.sulcredi.coop.br/cob', [
                    'calendario' => ['expiracao' => 3600],
                    'valor' => ['original' => $this->amount],
                    'chave' => config('services.onz.pix_key'),
                    'solicitacaoPagador' => 'Recarga de saldo',
                ]);


            $this->qrCodeImage = $response['image'] ?? null;
            $this->success = "Escaneie o QR Code para recarregar seu saldo.";
            // Guarde o txid em uma tabela temporária ou log para associar no webhook depois!

        } catch (RequestException $e) {
            $this->error = 'Erro ao comunicar com a API do Pix: ' . $e->getMessage();
            Log::error('Erro ao gerar QR Code Pix: ' . $e->getMessage());
            return response()->json([
                'error' => 'Erro ao gerar QR Code Pix: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function render()
    {
        return view('livewire.pix-recharge');
    }
}
