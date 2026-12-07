<?php

namespace App\Http\Controllers;

use App\Services\PaystackAiPersonaUnlockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use UnexpectedValueException;

class PaystackWebhookController extends Controller
{
    public function webhook(
        Request $request,
        PaystackAiPersonaUnlockService $aiPayments
    ) {
        $secret = config('services.paystack.secret_key');
        abort_unless($secret, 503, 'Paystack is not configured.');

        $signature = (string) $request->header('x-paystack-signature');
        $expected = hash_hmac('sha512', $request->getContent(), $secret);
        abort_unless($signature !== '' && hash_equals($expected, $signature), 400, 'Invalid Paystack signature.');

        $event = json_decode($request->getContent(), true);
        abort_unless(is_array($event), 400, 'Invalid Paystack event.');

        if (($event['event'] ?? null) === 'charge.success') {
            $data = $event['data'] ?? null;
            abort_unless(is_array($data), 400, 'Invalid Paystack payment event.');

            try {
                $metadata = $data['metadata'] ?? [];
                if (! is_array($metadata) || ! in_array(
                    $metadata['payment_type'] ?? null,
                    ['ai_persona_unlock', 'ai_chat_activation'],
                    true
                )) {
                    return response()->json(['received' => true]);
                }

                $aiPayments->completeFromWebhook($data);
            } catch (UnexpectedValueException $exception) {
                Log::warning('Paystack AI chat unlock webhook did not match a pending payment.', [
                    'error' => $exception->getMessage(),
                ]);
                abort(400, 'Invalid Paystack payment details.');
            }
        }

        return response()->json(['received' => true]);
    }
}
