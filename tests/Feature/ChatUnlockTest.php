<?php

namespace Tests\Feature;

use App\Models\AiPersonaUnlockPayment;
use App\Models\AiPracticeMessage;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatUnlockTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_opens_ai_chat_sessions_and_ignores_legacy_host_role_input(): void
    {
        config(['services.paystack.secret_key' => 'sk_test_example']);

        $this->post(route('register'), [
            'name' => 'New Member',
            'email' => 'new-member@example.test',
            'password' => 'password123',
            'role' => 'host',
            'adult' => '1',
        ])->assertRedirect(route('inbox'));

        $this->assertDatabaseHas('users', [
            'email' => 'new-member@example.test',
            'role' => 'user',
        ]);

        $this->get(route('inbox'))
            ->assertOk()
            ->assertSee('Chat sessions')
            ->assertSee('Available chat to earn partners')
            ->assertSee('Chats locked — activate to start chatting')
            ->assertSee('Activate Account — KSh 100.00')
            ->assertSee('Unlock to Chat')
            ->assertSee('blur-sm')
            ->assertViewHas('aiPersonas', fn ($aiPersonas) => $aiPersonas->count() === 30);
    }

    public function test_every_login_opens_ai_sessions_even_for_legacy_accounts(): void
    {
        config(['services.paystack.secret_key' => 'sk_test_example']);

        $legacyAccount = $this->createUser('host');

        $this->post(route('login'), [
            'email' => $legacyAccount->email,
            'password' => 'password',
        ])->assertRedirect(route('inbox'));

        $this->get(route('inbox'))
            ->assertOk()
            ->assertSee('Chat sessions')
            ->assertSee('Activate Account — KSh 100.00')
            ->assertViewHas('aiPersonas', fn ($aiPersonas) => $aiPersonas->count() === 30);
    }

    public function test_human_chat_and_host_checkout_routes_are_not_available(): void
    {
        $this->get('/chat/1')->assertNotFound();
        $this->post('/paystack/chat/1')->assertNotFound();
        $this->get('/paystack/chat/callback')->assertNotFound();
    }

    public function test_ai_persona_requires_unlock_before_chatting_for_any_account(): void
    {
        config([
            'services.openai.key' => null,
            'services.paystack.secret_key' => 'sk_test_example',
        ]);
        $account = $this->createUser('host');
        $persona = 'sophie-martin';

        $this->actingAs($account)
            ->get(route('ai-practice.show', $persona))
            ->assertOk()
            ->assertSee('KSh 100.00')
            ->assertSee('Activate Account');

        $this->postJson(route('ai-practice.reply', $persona), ['message' => 'Habari?'])
            ->assertForbidden();

        $payment = $this->pendingAiPayment($account);
        $payment->update(['status' => 'paid', 'paid_at' => now()]);

        $this->postJson(route('ai-practice.reply', $persona), ['message' => 'Habari?'])
            ->assertOk()
            ->assertJsonStructure(['reply']);

        $this->assertSame(2, AiPracticeMessage::count());
        $this->get(route('ai-practice.show', $persona))
            ->assertOk()
            ->assertSee('Habari?')
            ->assertSee('chat-earning-popup', false);

        $this->get(route('inbox'))
            ->assertOk()
            ->assertSee('chats unlocked')
            ->assertDontSee('Unlock to Chat');
        $this->postJson(route('ai-practice.reply', 'leo-fischer'), ['message' => 'Jambo?'])
            ->assertOk();
    }

    public function test_local_environment_does_not_unlock_personas_without_payment(): void
    {
        $this->app->detectEnvironment(static fn () => 'local');
        config(['chatearn.free_local_chat_testing' => false]);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $account = $this->createUser('user');

        $this->actingAs($account)
            ->get(route('inbox'))
            ->assertOk()
            ->assertSee('Chats locked')
            ->assertDontSee('chats unlocked');

        $this->postJson(route('ai-practice.reply', 'sophie-martin'), ['message' => 'Habari?'])
            ->assertForbidden();
        $this->postJson(route('ai-practice.reply', 'leo-fischer'), ['message' => 'Jambo?'])
            ->assertForbidden();

        $this->assertSame(0, AiPersonaUnlockPayment::count());
        $this->assertSame(0, AiPracticeMessage::count());
    }

    public function test_free_chat_testing_unlocks_only_in_local_environment(): void
    {
        $account = $this->createUser('user');
        config(['chatearn.free_local_chat_testing' => true]);

        $this->app->detectEnvironment(static fn () => 'local');
        $this->actingAs($account)
            ->get(route('inbox'))
            ->assertOk()
            ->assertSee('chats unlocked');
        $this->get(route('ai-practice.show', 'sophie-martin'))
            ->assertOk()
            ->assertDontSee('Activate Account');
        $this->assertSame(0, AiPersonaUnlockPayment::count());

        $this->app->detectEnvironment(static fn () => 'production');
        $this->get(route('inbox'))
            ->assertOk()
            ->assertSee('Chats locked')
            ->assertDontSee('chats unlocked');
    }

    public function test_free_local_chat_testing_is_disabled_by_default(): void
    {
        $this->assertFalse(config('chatearn.free_local_chat_testing'));
    }

    public function test_ai_partner_uses_the_attached_conversational_learning_instructions(): void
    {
        config(['services.gemini.key' => 'test-gemini-key']);
        Http::fake([
            '*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [['text' => 'Habari! What does that phrase mean?']],
                    ],
                ]],
            ]),
        ]);

        $account = $this->createUser('user');
        $payment = $this->pendingAiPayment($account);
        $payment->update(['status' => 'paid', 'paid_at' => now()]);

        $this->actingAs($account)
            ->postJson(route('ai-practice.reply', 'sophie-martin'), ['message' => 'Niaje?'])
            ->assertOk()
            ->assertJsonPath('reply', 'Habari! What does that phrase mean?');

        Http::assertSent(function (Request $request): bool {
            $instructions = $request->data()['systemInstruction']['parts'][0]['text'] ?? '';

            return $request->url() === 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.1-flash-lite:generateContent'
                && str_contains($instructions, 'You are roleplaying as Sophie Martin')
                && str_contains($instructions, 'You are a fictional AI-powered language-learning character.')
                && str_contains($instructions, 'Do not make every message about learning Kiswahili.')
                && str_contains($instructions, 'Do not ask a question after every response.');
        });
    }

    public function test_earnings_are_credited_for_each_six_completed_chats_per_persona(): void
    {
        config(['services.gemini.key' => 'test-gemini-key']);
        Http::fake([
            '*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [['text' => 'Habari!']],
                    ],
                ]],
            ]),
        ]);

        $account = $this->createUser('user');
        $this->pendingGlobalActivation($account)->update(['status' => 'paid', 'paid_at' => now()]);

        foreach (array_fill(0, 5, 'sophie-martin') as $persona) {
            $this->sendCompletedChat($account, $persona)->assertJsonPath('earning', null);
        }
        $this->sendCompletedChat($account, 'leo-fischer');
        $this->assertSame(0, (int) $account->fresh()->earnings_kobo);
        $this->assertSame(0, Transaction::where('type', 'message_earning')->count());

        $this->sendCompletedChat($account, 'sophie-martin')
            ->assertJsonPath('earning.amount_kobo', 3000);
        $this->assertSame(3000, (int) $account->fresh()->earnings_kobo);
        $this->assertSame(1, Transaction::where('type', 'message_earning')->count());

        foreach (array_fill(0, 5, 'leo-fischer') as $persona) {
            $this->sendCompletedChat($account, $persona);
        }
        $this->assertSame(6000, (int) $account->fresh()->earnings_kobo);

        foreach (array_fill(0, 6, 'sophie-martin') as $persona) {
            $response = $this->sendCompletedChat($account, $persona);
        }

        $response->assertJsonPath('earning.amount_kobo', 3000);
        $this->assertSame(9000, (int) $account->fresh()->earnings_kobo);
        $this->assertSame(3, Transaction::where('type', 'message_earning')->count());
        $this->actingAs($account->fresh())
            ->get(route('wallet'))
            ->assertOk()
            ->assertSee('Available earnings')
            ->assertSee('KSh 90.00')
            ->assertSee('Chat earnings');
    }

    public function test_failed_ai_reply_does_not_count_toward_chat_earnings(): void
    {
        config(['services.gemini.key' => 'test-gemini-key']);
        Http::fake([
            '*' => Http::response(['candidates' => []]),
        ]);

        $account = $this->createUser('user');
        $this->pendingGlobalActivation($account)->update(['status' => 'paid', 'paid_at' => now()]);

        $this->actingAs($account)
            ->postJson(route('ai-practice.reply', 'sophie-martin'), ['message' => 'Habari?'])
            ->assertServiceUnavailable();

        $this->assertSame(0, (int) $account->fresh()->earnings_kobo);
        $this->assertSame(0, AiPracticeMessage::count());
        $this->assertSame(0, DB::table('ai_practice_earning_progress')->count());
        $this->assertSame(0, Transaction::where('type', 'message_earning')->count());
    }

    public function test_activation_checkout_uses_configured_ksh_amount_and_all_chat_entitlement(): void
    {
        config(['services.paystack.secret_key' => 'sk_test_example']);
        Http::fake([
            'api.paystack.co/transaction/initialize' => function (Request $request) {
                return Http::response([
                    'status' => true,
                    'data' => [
                        'authorization_url' => 'https://checkout.paystack.com/ai-test',
                        'reference' => $request->data()['reference'],
                    ],
                ]);
            },
        ]);

        $account = $this->createUser('host');

        $this->actingAs($account)
            ->post(route('paystack.ai-practice.activate'))
            ->assertRedirect('https://checkout.paystack.com/ai-test');

        $payment = AiPersonaUnlockPayment::firstOrFail();
        $this->assertSame('pending', $payment->status);
        $this->assertSame($account->id, $payment->learner_id);
        $this->assertSame('all-ai-chats', $payment->persona_slug);
        $this->assertSame(10000, $payment->amount_kobo);
        $this->assertSame(0, Transaction::count());

        Http::assertSent(fn (Request $request) => $request->url() === 'https://api.paystack.co/transaction/initialize'
            && $request->data()['amount'] === 10000
            && $request->data()['currency'] === 'KES'
            && $request->data()['metadata']['payment_type'] === 'ai_chat_activation'
            && $request->data()['metadata']['learner_id'] === $account->id
            && $request->data()['metadata']['persona_slug'] === 'all-ai-chats'
        );
    }

    public function test_activation_retries_with_a_new_reference_after_paystack_marks_old_checkout_abandoned(): void
    {
        config(['services.paystack.secret_key' => 'sk_test_example']);
        $account = $this->createUser('user');
        $stalePayment = $this->pendingGlobalActivation($account);
        $stalePayment->update(['checkout_url' => 'https://checkout.paystack.com/stale']);

        Http::fake([
            'api.paystack.co/transaction/verify/*' => Http::response([
                'status' => true,
                'data' => [
                    ...$this->successfulActivationData($stalePayment),
                    'status' => 'abandoned',
                ],
            ]),
            'api.paystack.co/transaction/initialize' => function (Request $request) {
                return Http::response([
                    'status' => true,
                    'data' => [
                        'authorization_url' => 'https://checkout.paystack.com/retry',
                        'reference' => $request->data()['reference'],
                    ],
                ]);
            },
        ]);

        $this->actingAs($account)
            ->post(route('paystack.ai-practice.activate'))
            ->assertRedirect('https://checkout.paystack.com/retry');

        $this->assertSame('failed', $stalePayment->fresh()->status);
        $this->assertDatabaseHas('ai_persona_unlock_payments', [
            'learner_id' => $account->id,
            'persona_slug' => 'all-ai-chats',
            'status' => 'pending',
            'checkout_url' => 'https://checkout.paystack.com/retry',
        ]);
        $this->assertSame(2, AiPersonaUnlockPayment::where('learner_id', $account->id)->count());
        Http::assertSent(fn (Request $request) => $request->url() === 'https://api.paystack.co/transaction/initialize'
            && $request->data()['reference'] !== $stalePayment->paystack_reference
        );
    }

    public function test_verified_activation_unlocks_all_ai_chats_with_one_payment(): void
    {
        config(['services.paystack.secret_key' => 'sk_test_example']);
        $account = $this->createUser('user');
        $payment = $this->pendingGlobalActivation($account);
        Http::fake([
            'api.paystack.co/transaction/verify/*' => Http::response([
                'status' => true,
                'data' => $this->successfulActivationData($payment),
            ]),
        ]);

        $this->actingAs($account)
            ->get(route('paystack.ai-practice.callback', ['reference' => $payment->paystack_reference]))
            ->assertRedirect(route('inbox'))
            ->assertSessionHas('ok', 'Account activated. All your Kiswahili practice partners are now unlocked.');

        $this->assertSame('paid', $payment->fresh()->status);
        $this->assertSame(1, Transaction::where('type', 'ai_chat_activation_purchase')->count());
        $this->assertSame(-10000, Transaction::where('type', 'ai_chat_activation_purchase')->value('amount_kobo'));

        $this->get(route('inbox'))
            ->assertOk()
            ->assertSee('chats unlocked')
            ->assertSee('Sophie Martin')
            ->assertSee('Leo Fischer')
            ->assertDontSee('Unlock to Chat');

        $this->postJson(route('ai-practice.reply', 'leo-fischer'), ['message' => 'Habari?'])
            ->assertOk()
            ->assertJsonStructure(['reply']);
        $this->assertSame(2, AiPracticeMessage::count());

        $this->get(route('ai-practice.show', 'sophie-martin'))
            ->assertOk()
            ->assertSee('Sophie Martin')
            ->assertDontSee('Activate Account');
    }

    public function test_verified_payment_unlocks_saved_ai_roleplay_once(): void
    {
        config(['services.paystack.secret_key' => 'sk_test_example']);
        $account = $this->createUser('user');
        $payment = $this->pendingAiPayment($account);
        Http::fake([
            'api.paystack.co/transaction/verify/*' => Http::response([
                'status' => true,
                'data' => $this->successfulAiPaystackData($payment),
            ]),
        ]);

        $this->actingAs($account)
            ->get(route('paystack.ai-practice.callback', ['reference' => $payment->paystack_reference]))
            ->assertRedirect(route('ai-practice.show', $payment->persona_slug))
            ->assertSessionHas('ok');
        $this->get(route('paystack.ai-practice.callback', ['reference' => $payment->paystack_reference]));

        $this->assertSame('paid', $payment->fresh()->status);
        $this->assertSame(1, Transaction::where('type', 'ai_persona_unlock_purchase')->count());
        $this->assertSame(-10000, Transaction::where('type', 'ai_persona_unlock_purchase')->value('amount_kobo'));
        $this->assertSame(0, Transaction::where('type', 'chat_unlock_earning')->count());

        $this->postJson(route('ai-practice.reply', $payment->persona_slug), ['message' => 'Habari?'])
            ->assertOk();
        $this->assertSame(2, AiPracticeMessage::count());
    }

    public function test_ai_payment_webhook_is_signature_checked_and_idempotent(): void
    {
        $secret = 'sk_test_example';
        config(['services.paystack.secret_key' => $secret]);
        $account = $this->createUser('user');
        $payment = $this->pendingAiPayment($account);
        $payload = json_encode([
            'event' => 'charge.success',
            'data' => $this->successfulAiPaystackData($payment),
        ], JSON_THROW_ON_ERROR);
        $signature = hash_hmac('sha512', $payload, $secret);
        $server = ['CONTENT_TYPE' => 'application/json', 'HTTP_X_PAYSTACK_SIGNATURE' => $signature];

        $this->call('POST', route('paystack.webhook'), [], [], [], $server, $payload)->assertOk();
        $this->call('POST', route('paystack.webhook'), [], [], [], $server, $payload)->assertOk();

        $this->assertSame('paid', $payment->fresh()->status);
        $this->assertSame(1, Transaction::where('type', 'ai_persona_unlock_purchase')->count());
    }

    public function test_activation_webhook_unlocks_every_persona_once(): void
    {
        $secret = 'sk_test_example';
        config(['services.paystack.secret_key' => $secret]);
        $account = $this->createUser('user');
        $payment = $this->pendingGlobalActivation($account);
        $payload = json_encode([
            'event' => 'charge.success',
            'data' => $this->successfulActivationData($payment),
        ], JSON_THROW_ON_ERROR);
        $signature = hash_hmac('sha512', $payload, $secret);
        $server = ['CONTENT_TYPE' => 'application/json', 'HTTP_X_PAYSTACK_SIGNATURE' => $signature];

        $this->call('POST', route('paystack.webhook'), [], [], [], $server, $payload)->assertOk();
        $this->call('POST', route('paystack.webhook'), [], [], [], $server, $payload)->assertOk();

        $this->assertSame('paid', $payment->fresh()->status);
        $this->assertSame(1, Transaction::where('type', 'ai_chat_activation_purchase')->count());
        $this->actingAs($account)
            ->postJson(route('ai-practice.reply', 'leo-fischer'), ['message' => 'Jambo?'])
            ->assertOk();
    }

    public function test_payment_verification_rejects_a_mismatched_amount(): void
    {
        config(['services.paystack.secret_key' => 'sk_test_example']);
        $account = $this->createUser('user');
        $payment = $this->pendingAiPayment($account);
        $data = $this->successfulAiPaystackData($payment);
        $data['amount'] = 9999;

        Http::fake([
            'api.paystack.co/transaction/verify/*' => Http::response([
                'status' => true,
                'data' => $data,
            ]),
        ]);

        $this->actingAs($account)
            ->get(route('paystack.ai-practice.callback', ['reference' => $payment->paystack_reference]))
            ->assertRedirect(route('ai-practice.show', $payment->persona_slug))
            ->assertSessionHasErrors('payment');

        $this->assertSame('pending', $payment->fresh()->status);
        $this->postJson(route('ai-practice.reply', $payment->persona_slug), ['message' => 'Habari?'])
            ->assertForbidden();
    }

    private function pendingAiPayment(User $account): AiPersonaUnlockPayment
    {
        return AiPersonaUnlockPayment::create([
            'learner_id' => $account->id,
            'persona_slug' => 'sophie-martin',
            'entitlement_key' => $account->id.':sophie-martin',
            'paystack_reference' => 'ai-test-'.uniqid(),
            'amount_kobo' => 10000,
            'status' => 'pending',
        ]);
    }

    private function pendingGlobalActivation(User $account): AiPersonaUnlockPayment
    {
        return AiPersonaUnlockPayment::create([
            'learner_id' => $account->id,
            'persona_slug' => 'all-ai-chats',
            'entitlement_key' => $account->id.':all-ai-chats',
            'paystack_reference' => 'activation-test-'.uniqid(),
            'amount_kobo' => 10000,
            'status' => 'pending',
        ]);
    }

    private function sendCompletedChat(User $account, string $persona)
    {
        return $this->actingAs($account)
            ->postJson(route('ai-practice.reply', $persona), ['message' => 'Habari?'])
            ->assertOk()
            ->assertJsonStructure(['reply']);
    }

    private function successfulAiPaystackData(AiPersonaUnlockPayment $payment): array
    {
        return [
            'id' => 654321,
            'reference' => $payment->paystack_reference,
            'amount' => 10000,
            'currency' => 'KES',
            'status' => 'success',
            'metadata' => [
                'payment_type' => 'ai_persona_unlock',
                'ai_persona_payment_id' => $payment->id,
                'learner_id' => $payment->learner_id,
                'persona_slug' => $payment->persona_slug,
            ],
        ];
    }

    private function successfulActivationData(AiPersonaUnlockPayment $payment): array
    {
        return [
            'id' => 765432,
            'reference' => $payment->paystack_reference,
            'amount' => 10000,
            'currency' => 'KES',
            'status' => 'success',
            'metadata' => [
                'payment_type' => 'ai_chat_activation',
                'ai_chat_activation_id' => $payment->id,
                'learner_id' => $payment->learner_id,
                'persona_slug' => 'all-ai-chats',
            ],
        ];
    }

    private function createUser(string $role): User
    {
        return User::create([
            'name' => ucfirst($role).' Test',
            'email' => $role.'-'.uniqid().'@example.test',
            'password' => 'password',
            'role' => $role,
        ]);
    }
}
