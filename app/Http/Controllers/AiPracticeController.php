<?php

namespace App\Http\Controllers;

use App\Exceptions\PaymentInProgressException;
use App\Models\AiPersonaUnlockPayment;
use App\Models\AiPracticeMessage;
use App\Models\Transaction;
use App\Models\User;
use App\Services\KiswahiliRoleplayPartner;
use App\Services\PaystackAiPersonaUnlockService;
use App\Services\PaystackGateway;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use UnexpectedValueException;

class AiPracticeController extends Controller
{
    public function inbox(Request $request)
    {
        $learnerId = $request->user()->id;

        $aiPersonas = collect(config('kiswahili_personas'))
            ->map(fn (array $profile, string $slug) => [
                'slug' => $slug,
                ...$profile
            ])
            ->values();

        $activated = $this->isGloballyActivated($learnerId);

        $unlockedAiPersonaSlugs = AiPersonaUnlockPayment::query()
            ->where('learner_id', $learnerId)
            ->where('status', 'paid')
            ->pluck('persona_slug');

        return view('inbox', [
            'aiPersonas' => $aiPersonas,
            'aiChatsActivated' => $activated,
            'unlockedAiPersonaSlugs' => $activated
                ? $aiPersonas->pluck('slug')
                : $unlockedAiPersonaSlugs,

            'amountKobo' => (int) config('chatearn.chat_unlock_amount_kobo'),

            'paystackConfigured' => (bool) config('services.paystack.secret_key'),
        ]);
    }


    public function show(Request $request, string $persona)
    {
        $profile = $this->persona($persona);

        $unlocked = $this->isUnlocked(
            $request->user()->id,
            $persona
        );

        $messages = $unlocked
            ? AiPracticeMessage::query()
                ->where('user_id', $request->user()->id)
                ->where('persona_slug', $persona)
                ->orderByDesc('id')
                ->limit(100)
                ->get()
                ->reverse()
                ->values()
            : collect();

        return view('ai-practice.show', [
            'persona' => $profile,
            'unlocked' => $unlocked,
            'messages' => $messages,

            'amountKobo' => (int) config('chatearn.chat_unlock_amount_kobo'),

            'paystackConfigured' => (bool) config('services.paystack.secret_key'),

            'openAiConfigured' => (bool) config('services.openai.key'),
        ]);
    }


    public function reply(
        Request $request,
        string $persona,
        KiswahiliRoleplayPartner $roleplay
    ) {
        $profile = $this->persona($persona);

        abort_unless(
            $this->isUnlocked($request->user()->id, $persona),
            403,
            'Unlock this practice conversation first.'
        );

        $validated = $request->validate([
            'message' => 'required|string|max:1000'
        ]);


        // Retrieve this character's previous conversation.
        // Each character maintains a separate conversation.

        $history = AiPracticeMessage::query()
            ->where('user_id', $request->user()->id)
            ->where('persona_slug', $persona)
            ->orderByDesc('id')
            ->limit(12)
            ->get()
            ->reverse()
            ->map(fn (AiPracticeMessage $turn) => [
                'role' => $turn->speaker,
                'content' => $turn->body,
            ])
            ->all();


        try {

            // Generate a natural conversation response.
            $answer = $roleplay->reply(
                $profile,
                $history,
                $validated['message']
            );

        } catch (
            ConnectionException |
            RequestException |
            UnexpectedValueException $exception
        ) {

            Log::warning('Kiswahili practice conversation failed.', [
                'learner_id' => $request->user()->id,
                'persona' => $persona,
                'exception' => $exception,
            ]);

            return response()->json([
                'message' => 'Your practice partner is temporarily unavailable. Please try again.',
            ], 503);
        }


        // Save both sides of the conversation.

        $chatResult = DB::transaction(function () use (
            $request,
            $persona,
            $validated,
            $answer
        ) {
            $user = User::query()->lockForUpdate()->findOrFail($request->user()->id);

            AiPracticeMessage::create([
                'user_id' => $user->id,
                'persona_slug' => $persona,
                'speaker' => 'user',
                'body' => $validated['message'],
            ]);

            $reply = AiPracticeMessage::create([
                'user_id' => $user->id,
                'persona_slug' => $persona,
                'speaker' => 'assistant',
                'body' => $answer,
            ]);

            DB::table('ai_practice_earning_progress')->insertOrIgnore([
                'user_id' => $user->id,
                'persona_slug' => $persona,
                'completed_chats' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $progress = DB::table('ai_practice_earning_progress')
                ->where('user_id', $user->id)
                ->where('persona_slug', $persona)
                ->lockForUpdate()
                ->first();

            $completedChats = $progress->completed_chats + 1;
            DB::table('ai_practice_earning_progress')
                ->where('id', $progress->id)
                ->update([
                    'completed_chats' => $completedChats,
                    'updated_at' => now(),
                ]);

            $earningKobo = 0;
            if ($completedChats % 6 === 0) {
                $earningKobo = 3000;
                $user->forceFill([
                    'earnings_kobo' => (int) $user->earnings_kobo + $earningKobo,
                ])->save();

                Transaction::create([
                    'user_id' => $user->id,
                    'type' => 'message_earning',
                    'amount_cents' => 0,
                    'amount_kobo' => $earningKobo,
                    'currency' => 'KES',
                    'meta' => [
                        'persona_slug' => $persona,
                        'completed_chats' => $completedChats,
                    ],
                ]);
            }

            return [
                'reply' => $reply,
                'earning_kobo' => $earningKobo,
            ];
        });


        return response()->json([
            'reply' => $chatResult['reply']->body,
            'earning' => $chatResult['earning_kobo'] > 0
                ? ['amount_kobo' => $chatResult['earning_kobo']]
                : null,
        ]);
    }


    public function activate(
        Request $request,
        PaystackAiPersonaUnlockService $payments,
        PaystackGateway $gateway
    ) {

        if ($this->isGloballyActivated($request->user()->id)) {

            return redirect()
                ->route('inbox')
                ->with('ok', 'Your practice conversations are already activated.');
        }

        abort_unless(
            config('services.paystack.secret_key'),
            503,
            'Paystack is not configured.'
        );

        abort_if(
            (int) config('chatearn.chat_unlock_amount_kobo') < 1,
            503,
            'Practice conversation activation amount is not configured.'
        );


        try {

            $checkoutUrl = $payments->start(
                $request->user(),
                PaystackAiPersonaUnlockService::ALL_PERSONAS_SLUG,
                $gateway
            );

        } catch (PaymentInProgressException) {

            return back()->withErrors([
                'payment' => 'Your account activation checkout is being prepared. Please try again shortly.'
            ]);

        } catch (
            ConnectionException |
            RequestException |
            UnexpectedValueException $exception
        ) {

            Log::error('Paystack practice activation checkout failed.', [
                'learner_id' => $request->user()->id,
                'error' => $exception->getMessage(),
            ]);

            return back()->withErrors([
                'payment' => 'We could not start Paystack checkout. Please try again.'
            ]);
        }


        if ($checkoutUrl === null) {

            return redirect()
                ->route('inbox')
                ->with('ok', 'Your practice conversations are already activated.');
        }

        return redirect()->away($checkoutUrl);
    }


    public function callback(
        Request $request,
        PaystackAiPersonaUnlockService $payments,
        PaystackGateway $gateway
    ) {

        $reference = $request->query(
            'reference',
            $request->query('trxref')
        );

        abort_unless(
            is_string($reference) && $reference !== '',
            400,
            'Missing Paystack reference.'
        );


        $payment = AiPersonaUnlockPayment::query()
            ->where('learner_id', $request->user()->id)
            ->where('paystack_reference', $reference)
            ->firstOrFail();


        try {

            $paid = $payments->verifyAndComplete(
                $payment,
                $gateway
            );

        } catch (
            ConnectionException |
            RequestException |
            UnexpectedValueException $exception
        ) {

            Log::error('Paystack practice payment verification failed.', [
                'payment_id' => $payment->id,
                'error' => $exception->getMessage(),
            ]);

            return $this->paymentRedirect($payment)
                ->withErrors([
                    'payment' => 'We could not verify the payment yet. Refresh this page shortly or contact support.'
                ]);
        }


        if (! $paid) {

            return $this->paymentRedirect($payment)
                ->withErrors([
                    'payment' => 'The payment was not completed. You can try again when ready.'
                ]);
        }


        $message = $payment->persona_slug === PaystackAiPersonaUnlockService::ALL_PERSONAS_SLUG
            ? 'Account activated. All your Kiswahili practice partners are now unlocked.'
            : 'Practice conversation unlocked. You can now start learning together.';


        return $this->paymentRedirect($payment)
            ->with('ok', $message);
    }


    private function persona(string $slug): array
    {
        $profile = config("kiswahili_personas.{$slug}");

        abort_unless(is_array($profile), 404);

        return [
            'slug' => $slug,
            ...$profile
        ];
    }


    private function isUnlocked(
        int $learnerId,
        string $personaSlug
    ): bool {

        return $this->isGloballyActivated($learnerId)
            || AiPersonaUnlockPayment::query()
                ->where('learner_id', $learnerId)
                ->where('persona_slug', $personaSlug)
                ->where('status', 'paid')
                ->exists();
    }


    private function isGloballyActivated(int $learnerId): bool
    {
        return (app()->environment('local') && config('chatearn.free_local_chat_testing'))
            || AiPersonaUnlockPayment::query()
                ->where('learner_id', $learnerId)
                ->where('status', 'paid')
                ->exists();
    }


    private function paymentRedirect(AiPersonaUnlockPayment $payment)
    {
        return $payment->persona_slug === PaystackAiPersonaUnlockService::ALL_PERSONAS_SLUG

            ? redirect()->route('inbox')

            : redirect()->route(
                'ai-practice.show',
                $payment->persona_slug
            );
    }
}