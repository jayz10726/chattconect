<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use UnexpectedValueException;

class PaystackGateway
{
    public function initialize(string $email, int $amountKobo, string $reference, string $callbackUrl, array $metadata): string
    {
        $response = Http::withToken(config('services.paystack.secret_key'))
            ->acceptJson()
            ->timeout(25)
            ->post('https://api.paystack.co/transaction/initialize', [
                'email' => $email,
                'amount' => $amountKobo,
                'currency' => 'KES',
                'reference' => $reference,
                'callback_url' => $callbackUrl,
                'metadata' => $metadata,
            ]);
        $response->throw();

        if ($response->json('status') !== true) {
            throw new UnexpectedValueException('Paystack declined checkout initialization.');
        }

        $data = $response->json('data');
        $checkoutUrl = is_array($data) ? ($data['authorization_url'] ?? null) : null;
        $returnedReference = is_array($data) ? ($data['reference'] ?? null) : null;

        if (
            ! is_string($checkoutUrl)
            || ! str_starts_with($checkoutUrl, 'https://checkout.paystack.com/')
            || $returnedReference !== $reference
        ) {
            throw new UnexpectedValueException('Paystack returned an invalid checkout response.');
        }

        return $checkoutUrl;
    }

    public function verify(string $reference): array
    {
        $response = Http::withToken(config('services.paystack.secret_key'))
            ->acceptJson()
            ->timeout(25)
            ->get('https://api.paystack.co/transaction/verify/'.urlencode($reference));
        $response->throw();

        if ($response->json('status') !== true) {
            throw new UnexpectedValueException('Paystack declined payment verification.');
        }

        $data = $response->json('data');
        if (! is_array($data)) {
            throw new UnexpectedValueException('Paystack returned an invalid verification response.');
        }

        return $data;
    }
}
