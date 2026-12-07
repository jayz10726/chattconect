<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use UnexpectedValueException;

class KiswahiliRoleplayPartner
{
    public function reply(array $persona, array $history, string $message): string
    {
        $apiKey = config('services.openai.key');

        if ($apiKey) {
            $conversation = array_map(
                fn (array $turn) => ['role' => $turn['role'], 'content' => $turn['content']],
                array_slice($history, -12)
            );
            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->timeout(25)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => config('services.openai.model', 'gpt-4o-mini'),
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => "Role-play as {$persona['name']}, a fictional AI persona from {$persona['country']}, preparing to visit Kenya and learn beginner Kenyan Kiswahili. You are not a real person; if asked, say clearly that you are an AI practice character. The learner is practising by helping you. Ask short, natural questions about phrases and travel situations, try simple Kiswahili, and respond warmly when corrected. Keep replies concise and beginner-friendly. Do not claim real experiences or imply that a real person is waiting.",
                        ],
                        ...$conversation,
                        ['role' => 'user', 'content' => $message],
                    ],
                ])->throw();

            $answer = $response->json('choices.0.message.content');
            if (! is_string($answer) || trim($answer) === '') {
                throw new UnexpectedValueException('The AI roleplay partner returned an empty answer.');
            }

            return trim($answer);
        }

        return $this->offlineReply($persona, $message);
    }

    private function offlineReply(array $persona, string $message): string
    {
        $text = Str::lower($message);

        if (preg_match('/\b(habari|jambo|hello|hi|greet)\b/u', $text)) {
            return "Habari! I’m {$persona['name']}, an AI practice character from {$persona['country']}. I’m learning too—does “Habari?” mean “How are you?” in Kiswahili?";
        }

        if (preg_match('/\b(asante|thank|tafadhali|please)\b/u', $text)) {
            return 'Asante sana! I’m practising polite phrases. Could you show me how to use “tafadhali” when asking for something in Kenya?';
        }

        if (preg_match('/\b(food|eat|chai|restaurant|market|menu)\b/u', $text)) {
            return 'That sounds useful! I’d like to order chai. How could I ask for a cup politely in Kiswahili?';
        }

        if (preg_match('/\b(matatu|direction|where|street|travel|bus|taxi)\b/u', $text)) {
            return 'I’m still learning travel phrases. How would I politely ask for directions to the city centre in Kiswahili?';
        }

        return "Thanks for helping me practise! I’m interested in {$persona['interest']}. What is one useful Kiswahili phrase I should learn for that?";
    }
}
