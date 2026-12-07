<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TutorTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_learner_can_practise_and_continue_a_quiz(): void
    {
        config(['services.openai.key' => null]);
        $learner = $this->createUser('user');

        $response = $this->actingAs($learner)
            ->postJson(route('tutor.reply'), ['message' => 'Teach me greetings'])
            ->assertOk();
        $this->assertStringContainsString('Habari?', $response->json('reply'));

        $response = $this->postJson(route('tutor.reply'), ['message' => 'Quiz me'])->assertOk();
        $this->assertStringContainsString('Quick practice', $response->json('reply'));

        $response = $this->postJson(route('tutor.reply'), ['message' => 'tafadhali'])->assertOk();
        $this->assertStringContainsString("That's right!", $response->json('reply'));

        $this->get(route('tutor'))->assertOk()->assertSee('tafadhali');
    }

    public function test_legacy_accounts_can_use_ai_learning_tools(): void
    {
        $host = $this->createUser('host');

        $this->actingAs($host)
            ->get(route('tutor'))
            ->assertOk();

        $this->postJson(route('tutor.reply'), ['message' => 'Teach me greetings'])
            ->assertOk();
    }

    public function test_dashboard_and_inbox_focus_on_ai_chat_sessions(): void
    {
        $learner = $this->createUser('user');

        $this->actingAs($learner)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('AI Kiswahili tutor')
            ->assertSee('Your AI chat sessions')
            ->assertSee('Browse AI chats')
            ->assertSee('KSh 100.00')
            ->assertDontSee('local hosts');

        $this->get(route('inbox'))
            ->assertOk()
            ->assertSee('Chat sessions')
            ->assertSee('Sophie Martin')
            ->assertSee('Chat Sessions')
            ->assertDontSee('Explore');
    }

    public function test_configured_ai_provider_receives_recent_tutor_context(): void
    {
        config(['services.openai.key' => 'test-key']);
        Http::fake([
            'api.openai.com/*' => Http::response([
                'choices' => [['message' => ['content' => 'Habari means hello.']]],
            ]),
        ]);
        $learner = $this->createUser('user');

        $this->actingAs($learner)
            ->postJson(route('tutor.reply'), ['message' => 'What does habari mean?'])
            ->assertOk()
            ->assertJsonPath('reply', 'Habari means hello.');

        Http::assertSent(fn (Request $request) => str_contains($request->url(), '/v1/chat/completions')
            && $request->hasHeader('Authorization', 'Bearer test-key')
            && data_get($request->data(), 'messages.0.role') === 'system'
            && data_get($request->data(), 'messages.1.content') === 'What does habari mean?'
        );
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
