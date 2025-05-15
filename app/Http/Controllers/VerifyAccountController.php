<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class VerifyAccountController extends Controller
{
    // public function start()
    // {
    //     $user = Auth::user();

    //     // Cria ou atualiza account local
    //     Account::updateOrCreate(
    //         ['user_id' => $user->id],
    //         ['external_user_id' => $user->id, 'status' => 'init']
    //     );

    //     // Envia para Sumsub
    //     $response = Http::withHeaders([
    //         'X-App-Token' => config('services.sumsub.token'),
    //         'X-App-Access-Sig' => $this->generateSignature(),
    //     ])->post('https://api.sumsub.com/resources/applicants', [
    //         'externalUserId' => (string) $user->id,
    //         'email' => $user->email,
    //         'type' => 'individual'
    //     ]);

    //     if ($response->successful()) {
    //         // Aqui você pode redirecionar ou exibir a tela da Sumsub
    //         return redirect()->away('https://your.sumsub.link/sdks/...');
    //     }

    //     return back()->withErrors(['error' => 'Falha ao iniciar verificação.']);
    // }

    // private function generateSignature(): string
    // {
    //     $now = time();
    //     $body = ''; // se o body for vazio
    //     $secret = config('services.sumsub.secret');
    //     $message = $now . strtoupper('POST') . '/resources/applicants' . $body;

    //     return hash_hmac('sha256', $message, $secret);
    // }
}
