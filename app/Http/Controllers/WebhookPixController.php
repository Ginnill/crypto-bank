<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Transaction;
use Illuminate\Support\Facades\Session;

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

            if ($transaction) {
                Transaction::where('end_to_end_id', $endToEndId)->update([
                    'status' => 'completed',
                    'hash' => $endToEndId,
                ]);

                Log::info('Pix já registrado, atualizado!', [
                    'txId' => $txId,
                    'endToEndId' => $endToEndId,
                    'amount' => $amount
                ]);
            }

            Session::flash('pix', 'Pix received successfully!');

            return response()->json(['success' => true]);
        }

        // Qualquer outro evento, apenas registre
        Log::warning('Webhook Pix recebido mas não processado!', $request->all());
        return response()->json(['received' => true]);
    }
}
