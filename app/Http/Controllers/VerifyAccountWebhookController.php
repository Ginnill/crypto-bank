<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Account;

class VerifyAccountWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->all();

        return response()->json(['success' => true, 'payload' => $payload], 200);

        // // Validação básica inicial (opcional)
        // if (!$request->has(['type', 'externalUserId'])) {
        //     return response()->json(['error' => 'Invalid payload'], 422);
        // }

        // // Buscar usuário usando o externalUserId
        // $account = Account::where('external_user_id', $payload['externalUserId'])->first();

        // if (!$account) {
        //     Log::warning('Webhook: User not found', ['externalUserId' => $payload['externalUserId']]);
        //     return response()->json(['error' => 'User not found'], 404);
        // }

        // // Tratar tipos de eventos
        // switch ($payload['type']) {
        //     case 'applicantCreated':
        //         $account->update(['status' => 'created']);
        //         Log::info('Applicant created', $payload);
        //         break;

        //     case 'applicantPending':
        //         $account->update(['status' => 'pending']);
        //         Log::info('Applicant pending', $payload);
        //         break;

        //     case 'applicantReviewed':
        //         $status = data_get($payload, 'reviewResult.reviewAnswer', 'UNKNOWN');
        //         $account->update([
        //             'status' => strtolower($status), // ex: green, red
        //             'review_status' => 'completed'
        //         ]);
        //         Log::info('Applicant reviewed', $payload);
        //         break;

        //     case 'applicantActivated':
        //         $account->update(['status' => 'activated']);
        //         Log::info('Applicant activated', $payload);
        //         break;

        //     case 'applicantDeactivated':
        //         $account->update(['status' => 'deactivated']);
        //         Log::info('Applicant deactivated', $payload);
        //         break;

        //     case 'applicantReset':
        //         $account->update(['status' => 'reset']);
        //         Log::info('Applicant reset', $payload);
        //         break;

        //     default:
        //         Log::warning('Unhandled webhook type', ['type' => $payload['type']]);
        //         return response()->json(['error' => 'Unhandled webhook type'], 422);
        // }

        return response()->json(['success' => true], 200);
    }
}
