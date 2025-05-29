<?php

namespace App\Livewire;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
// use chillerlan\QRCode\QRCode;
// use chillerlan\QRCode\QROptions;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

use Livewire\Component;

class PixRecharge extends Component
{
    public $amount; // Valor da recarga em reais
    public $qrCodeImage, $copy_and_paste;
    public $error, $success;


    public function certHeader()
    {
        return [
            'cert'    => storage_path('certs/ECOMOVI_2.crt'), // crtPath
            'ssl_key' => storage_path('certs/ECOMOVI_2.key'), // keyPath
            'verify'  => false, // Desabilita verificação SSL (não recomendado em produção)
        ];
    }

    public function createQrCodeImage($qrCode)
    {
        $qrCode = new QrCode($qrCode);
        $qrCode->getSize();
        $writer = new PngWriter();
        $result = $writer->write($qrCode);
        $base64 = base64_encode($result->getString());

        return $base64;
    }

    public function getAuth()
    {
        try {
            $response = Http::withOptions($this->certHeader())
                ->asForm()->post(config('services.onz.oauth_url'), [
                    'client_id'     => config('services.onz.contas_client_id'),
                    'client_secret' => config('services.onz.contas_secret_id'),
                    'grant_type'    => 'client_credentials',
                    // 'scope'         => 'pix.write pix.read',
                ])->throw()->json();

            return $response ?? null;
        } catch (RequestException $e) {
            Log::info('Error getting access token: ' . $e->getMessage());
            $this->error = 'Error getting access token. Please try again later.';
            return $e->getCode(); // Retorna 401 se não autorizado
        }
    }

    public function generateQrCode()
    {
        $this->reset(['qrCodeImage', 'error', 'success']);

        // Validação simples
        $this->validate([
            'amount' => 'required|numeric|min:1',
        ]);


        try {
            $accessToken = $this->getAuth();


            if (blank(data_get($accessToken, 'access_token'))) {
                Log::info('Unauthorized access. Please check your credentials.', [$accessToken]);
                $this->error = 'Error creating Pix. Please try again later or contact support.';
                return response()->json(['error' => $this->error], 401);
            }

            $accessToken = data_get($accessToken, 'access_token');


            // $codigoCopiaCola = $this->GeraCopiaCola(config('services.onz.pix_key'), $this->amount, 'SOFY PAY', 'SAO PAULO', 'Recharge');

            $dataInvoice = [
                "calendario" => [
                    "expiracao" => 300
                ],
                "valor" => [
                    "original" => $this->amount
                ],
                "chave" => config('services.onz.pix_key'),
                "solicitacaoPagador" => "Invoice Pix"
            ];

            $response = Http::withToken($accessToken)
                ->withHeaders([
                    'x-idempotency-key' => (string) Str::uuid(),
                    'Content-Type: application/json', // Define o tipo de conteúdo como JSON
                ])
                ->withOptions($this->certHeader())
                ->post(config('services.onz.pix_url'), $dataInvoice)
                ->throw()->json();

            $this->qrCodeImage = $this->createQrCodeImage(data_get($response, 'pixCopiaECola')) ?? null;
            $this->copy_and_paste = data_get($response, 'pixCopiaECola') ?? null;
            $this->success = "Scan the QR code to top up your balance.";

            $fee = Auth::user()->userFees()->exists() ? Auth::user()->userFees->pix : 0;

            if (($this->amount - $fee) <= 0) {
                $this->error = 'The amount after fees must be greater than zero.';
                return response()->json(['error' => $this->error], 422);
            }

            DB::beginTransaction();
            Auth::user()->wallets()->firstOrCreate(
                [
                    'user_id' => Auth::id(),
                    'coin' => 'BRL',
                    'address' => 'coin_' . Auth::id(), // Gera um endereço único para a carteira
                    'network' => 'brl',
                    'networkName' => 'Real',
                ]
            );

            $transaction = Auth::user()->transactions()->create([
                'type' => 'recharge',
                'amount' => $this->amount,
                'fees' => $fee,
                'status' => 'pending', // Inicialmente pendente
                'hash' => $response['txid'] ?? null, // Armazene o código QR
                'coin' => 'BRL',
            ]);
            // Opcional — mas se usar Redis, facilita job rápido!
            DB::commit();
            // Guarde o txid em uma tabela temporária ou log para associar no webhook depois!

            // $this->registerPixWebhook(); // Registra o webhook para receber notificações de pagamento

            return response()->json([
                'qrCodeImage' => $this->qrCodeImage,
                'success' => $this->success,
            ]);
        } catch (RequestException $e) {
            DB::rollBack();
            $this->error = 'Error creating Pix. Please try again later or contact support.';
            Log::error('Erro ao gerar QR Code Pix: ' . $e->getMessage());
            return response()->json([
                'error' => 'Erro ao gerar QR Code Pix: ' . $e->getMessage(),
            ], 500);
        }
    }

    // Send Webhook to register Pix webhook
    public function registerPixWebhook()
    {
        $token = $this->getAuth(); // sua função de auth

        try {
            $response = Http::withToken($token)
                ->post(config('services.onz.webhook_url'), [
                    'uri' => 'https://sofypay.io/webhook/pix', // Seu endpoint público
                    'email' => 'gustavo@sofy.io',
                    'method' => 'POST',
                    'enabled' => true,
                    'pauseOnFail' => true,
                ])->json();

            return $response;
        } catch (RequestException $th) {
            Log::error('Erro ao registrar webhook Pix: ' . $th->getMessage());
            return response()->json([
                'error' => 'Erro ao registrar webhook Pix: ' . $th->getMessage(),
            ], 500);
        }
    }

    public function render()
    {
        return view('livewire.pix-recharge');
    }

    // QRCODE

    // function GeraCopiaCola($Chave, $Valor, $Beneficiario, $Cidade, $Identificador)
    // {
    //     $Valor = number_format($Valor, 2, '.', '');
    //     $Beneficiario = substr(trim($Beneficiario), 0, 25);
    //     $Cidade = substr(trim($Cidade), 0, 15);
    //     $Identificador = substr(trim($Identificador), 0, 25);

    //     $xChave = '01' . sprintf('%02d', strlen($Chave)) . $Chave;
    //     $xBCB = '0014BR.GOV.BCB.PIX';

    //     $Saida = '000201';
    //     $Saida .= '26' . sprintf('%02d', strlen($xBCB . $xChave)) . $xBCB . $xChave;
    //     $Saida .= '52040000' . '5303986';
    //     $Saida .= '54' . sprintf('%02d', strlen($Valor)) . $Valor;
    //     $Saida .= '5802BR';
    //     $Saida .= '59' . sprintf('%02d', strlen($Beneficiario)) . $Beneficiario;
    //     $Saida .= '60' . sprintf('%02d', strlen($Cidade)) . $Cidade;
    //     $Saida .= '62' . sprintf('%02d', strlen($Identificador) + 4) . '05' . sprintf('%02d', strlen($Identificador)) . $Identificador;
    //     $Saida .= '6304';

    //     return $Saida . $this->CRC16($Saida);
    // }

    // function CRC16($str)
    // {

    //     function charCodeAt($str, $i)
    //     {
    //         return ord(substr($str, $i, 1));
    //     }

    //     $crc = 0xFFFF;
    //     $strlen = strlen($str);

    //     for ($c = 0; $c < $strlen; $c++) {
    //         $crc ^= charCodeAt($str, $c) << 8;
    //         for ($i = 0; $i < 8; $i++) {
    //             if ($crc & 0x8000) {
    //                 $crc = ($crc << 1) ^ 0x1021;
    //             } else {
    //                 $crc = $crc << 1;
    //             }
    //         }
    //     }

    //     $hex = $crc & 0xFFFF;
    //     $hex = dechex($hex);
    //     $hex = strtoupper($hex);
    //     $hex = str_pad($hex, 4, '0', STR_PAD_LEFT);

    //     return $hex;
    // }

    // function GeraQRCodeTamanho($S)
    // {
    //     $qrcode = (new QRCode(new QROptions(['eccLevel' => QRCode::ECC_L, 'outputType' => QRCode::OUTPUT_MARKUP_SVG, 'addQuietzone' => false, 'markupDark' => '#000', 'markupLight' => 'transparent', 'version' => -1])));
    //     return array($qrcode->render($S), count($qrcode->getMatrix($S)->matrix()));
    // }
}
