<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class VerifyAccountController extends Controller
{
    public function generate()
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
                return response()->json(['token' => $response->json()['token']]);
            }
        } catch (\Throwable $th) {
            return response()->json(['error' => 'An error occurred: ' . $th->getMessage()], 500);
        }
    }
}
