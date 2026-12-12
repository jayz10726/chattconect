<?php

namespace App\Services;

use App\Exceptions\PaymentInProgressException;
use App\Models\AiPersonaUnlockPayment;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use UnexpectedValueException;

class PaystackAiPersonaUnlockService
{
    public const ALL_PERSONAS_SLUG = 'all-ai-chats';

    public function start(User $learner, string $personaSlug, PaystackGateway $gateway): ?string
    {
        $payment = DB::transaction(function () use ($learner, $personaSlug) {
            User::query()->lockForUpdate()->findOrFail($learner->id);

            if ($this->isUnlocked($learner->id, $personaSlug)) {
                return null;
            }

            $pending = AiPersonaUnlockPayment::query()
                ->where('learner_id', $learner->id)
                ->where('persona_slug', $personaSlug)
                ->where('status', 'pending')
                ->latest('id')
                ->first();

            if ($pending) {
                if ($pending->checkout_url) {
                    return $pending;
                }

                throw new PaymentInProgressException('AI persona checkout is already being prepared.');
            }

            return AiPersonaUnlockPayment::create([
                'learner_id' => $learner->id,
                'persona_slug' => $personaSlug,
                'entitlement_key' => $learner->id.':'.$personaSlug,
                'paystack_reference' => 'ai_'.Str::uuid(),
                'amount_kobo' => (int) config('chatearn.chat_unlock_amount_kobo'),
                'status' => 'pending',
            ]);
        });

        if ($payment === null) {
            return null;
        }

        if ($payment->checkout_url) {
            $paid = $this->settle($payment, $gateway->verify($payment->paystack_reference));
            if ($paid) {
                return null;
            }

            if ($payment->fresh()->status === 'failed') {
                return $this->start($learner, $personaSlug, $gateway);
            }

            return $payment->checkout_url;
        }

        try {
            $checkoutUrl = $gateway->initialize(
                $learner->email,
                $payment->amount_kobo,
                $payment->paystack_reference,
                route('paystack.ai-practice.callback'),
                $this->metadata($payment)
            );
            $payment->update(['checkout_url' => $checkoutUrl]);

            return $checkoutUrl;
        } catch (ConnectionException|RequestException|UnexpectedValueException $exception) {
            AiPersonaUnlockPayment::query()
                ->whereKey($payment->id)
                ->where('status', 'pending')
                ->update(['status' => 'failed', 'entitlement_key' => null, 'updated_at' => now()]);
            throw $exception;
        }
    }

    public function verifyAndComplete(AiPersonaUnlockPayment $payment, PaystackGateway $gateway): bool
    {
        return $this->settle($payment, $gateway->verify($payment->paystack_reference));
    }

    public function completeFromWebhook(array $data): void
    {
        $reference = $data['reference'] ?? null;
        if (! is_string($reference) || $reference === '') {
            throw new UnexpectedValueException('Paystack webhook is missing its reference.');
        }

        $payment = AiPersonaUnlockPayment::query()
            ->where('paystack_reference', $reference)
            ->where('status', 'pending')
            ->first();

        if ($payment) {
            $this->settle($payment, $data);
        }
    }

    private function settle(AiPersonaUnlockPayment $payment, array $data): bool
    {
        $metadata = $data['metadata'] ?? null;
        $isGlobalActivation = $payment->persona_slug === self::ALL_PERSONAS_SLUG;
        $paymentType = $isGlobalActivation ? 'ai_chat_activation' : 'ai_persona_unlock';
        $paymentIdKey = $isGlobalActivation ? 'ai_chat_activation_id' : 'ai_persona_payment_id';
        if (
            ($data['reference'] ?? null) !== $payment->paystack_reference
            || ($data['currency'] ?? null) !== 'KES'
            || (int) ($data['amount'] ?? 0) !== $payment->amount_kobo
            || ! is_array($metadata)
            || ($metadata['payment_type'] ?? null) !== $paymentType
            || (int) ($metadata[$paymentIdKey] ?? 0) !== $payment->id
            || (int) ($metadata['learner_id'] ?? 0) !== $payment->learner_id
            || ($metadata['persona_slug'] ?? null) !== $payment->persona_slug
        ) {
            throw new UnexpectedValueException('Paystack payment details do not match this persona unlock.');
        }

        if (($data['status'] ?? null) !== 'success') {
            if (in_array($data['status'] ?? null, ['failed', 'abandoned'], true)) {
                AiPersonaUnlockPayment::query()
                    ->whereKey($payment->id)
                    ->where('status', 'pending')
                    ->update(['status' => 'failed', 'entitlement_key' => null, 'updated_at' => now()]);
            }

            return false;
        }

        return DB::transaction(function () use ($payment, $data, $isGlobalActivation) {
            $lockedPayment = AiPersonaUnlockPayment::query()->lockForUpdate()->findOrFail($payment->id);
            if ($lockedPayment->status === 'paid') {
                return true;
            }
            if ($lockedPayment->status !== 'pending') {
                return false;
            }

            $lockedPayment->update([
                'status' => 'paid',
                'paid_at' => now(),
                'meta' => ['paystack_transaction_id' => $data['id'] ?? null],
            ]);

            Transaction::create([
                'user_id' => $lockedPayment->learner_id,
                'type' => $isGlobalActivation ? 'ai_chat_activation_purchase' : 'ai_persona_unlock_purchase',
                'amount_cents' => 0,
                'amount_kobo' => -$lockedPayment->amount_kobo,
                'currency' => 'KES',
                'meta' => [
                    'persona_slug' => $isGlobalActivation ? null : $lockedPayment->persona_slug,
                    'all_ai_chats' => $isGlobalActivation,
                    'payment_id' => $lockedPayment->id,
                ],
            ]);

            return true;
        });
    }

    private function isUnlocked(int $learnerId, string $personaSlug): bool
    {
        $payments = AiPersonaUnlockPayment::query()
            ->where('learner_id', $learnerId)
            ->where('status', 'paid');

        if ($personaSlug !== self::ALL_PERSONAS_SLUG) {
            $payments->where(function ($query) use ($personaSlug) {
                $query->where('persona_slug', $personaSlug)
                    ->orWhere('persona_slug', self::ALL_PERSONAS_SLUG);
            });
        }

        return $payments->exists();
    }

    private function metadata(AiPersonaUnlockPayment $payment): array
    {
        $isGlobalActivation = $payment->persona_slug === self::ALL_PERSONAS_SLUG;

        return [
            'payment_type' => $isGlobalActivation ? 'ai_chat_activation' : 'ai_persona_unlock',
            $isGlobalActivation ? 'ai_chat_activation_id' : 'ai_persona_payment_id' => $payment->id,
            'learner_id' => $payment->learner_id,
            'persona_slug' => $payment->persona_slug,
        ];
    }
}
