<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use UnexpectedValueException;

class KiswahiliTutor
{
    public function reply(string $message, array $history): string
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
                        ['role' => 'system', 'content' => 'You are a warm, accurate Kiswahili tutor for English-speaking visitors preparing to travel in Kenya. Teach practical Kenyan Kiswahili. Reply in clear English, include useful Kiswahili phrases and simple pronunciation guidance, and gently correct learner attempts. Keep replies concise and beginner-friendly.'],
                        ...$conversation,
                        ['role' => 'user', 'content' => $message],
                    ],
                ])->throw();

            $answer = $response->json('choices.0.message.content');
            if (! is_string($answer) || trim($answer) === '') {
                throw new UnexpectedValueException('The AI tutor returned an empty answer.');
            }

            return trim($answer);
        }

        return $this->offlineReply($message, $history);
    }

    private function offlineReply(string $message, array $history): string
    {
        $text = Str::lower($message);
        $lastAssistant = collect($history)->last(fn (array $turn) => $turn['role'] === 'assistant')['content'] ?? '';

        if (preg_match('/\b(hello|hi|greet\w*|salamu)\b/u', $text)) {
            return "Let's start with greetings you can use in Kenya:\n\n• Habari? (ha-BAH-ree) — How are you?/What's the news?\n• Nzuri, asante. (n-ZOO-ree, ah-SAHN-teh) — Fine, thank you.\n• Habari yako? — How are you? (to one person)\n\nTry replying with “Nzuri, asante.”";
        }

        if (preg_match('/\b(introduc\w*|name|meet|jina)\b/u', $text)) {
            return "To introduce yourself, say: “Jina langu ni …” (JEE-nah LAHN-goo nee …) — “My name is …”\n\nFor example: “Jina langu ni Alex.” You can add “Ninatoka …” (nee-nah-TOH-kah) — “I come from …”. What would you like to say about yourself?";
        }

        if (preg_match('/\b(food|eat|restaurant|menu|water|food|chakula|maji)\b/u', $text)) {
            return "At a restaurant, try:\n\n• Ningependa maji, tafadhali. (neen-geh-PEN-dah MAH-jee, tah-fah-DHAH-lee) — I would like water, please.\n• Naomba menyu. (nah-OHM-bah MEN-yoo) — May I have the menu?\n• Chakula kitamu! (chah-KOO-lah kee-TAH-moo) — The food is delicious!\n\n“Naomba …” is a polite way to ask for something.";
        }

        if (preg_match('/\b(direction\w*|where|matatu|taxi|transport|street|left|right|go|travel|naenda)\b/u', $text)) {
            return "For getting around, say: “Naomba kwenda …” (nah-OHM-bah KWEN-dah …) — “I would like to go to …”\n\nUseful words: kushoto (koo-SHOH-toh) = left, kulia (koo-LEE-ah) = right, moja kwa moja = straight ahead, and matatu (mah-TAH-too) = shared minibus.\n\nExample: “Naomba kwenda mjini, tafadhali.” — I would like to go downtown, please.";
        }

        if (str_contains($lastAssistant, 'Quick practice:') &&
            preg_match('/^(tafadhali|please|asante|jambo|hello|yes|no)$/u', trim($text))) {
            if (preg_match('/^(tafadhali|please)$/u', trim($text))) {
                return "That's right! “Tafadhali” means “please.” Want another quick practice question?";
            }

            return "Good try! The answer is “tafadhali” (tah-fah-DHAH-lee), which means “please.” Try saying it once, then ask me for another quiz.";
        }

        if (preg_match('/\b(please|thank|polite|asante|tafadhali|sorry)\b/u', $text)) {
            return "Two phrases that make every conversation warmer:\n\n• Tafadhali (tah-fah-DHAH-lee) — Please.\n• Asante sana (ah-SAHN-teh SAH-nah) — Thank you very much.\n• Samahani (sah-mah-HAH-nee) — Excuse me / I'm sorry.\n\nYou can say “Asante sana!” when someone helps you.";
        }

        if (preg_match('/\b(quiz|test|practice|check me)\b/u', $text)) {
            return "Quick practice: How do you say “please” in Kiswahili? Reply with your guess and I’ll check it.";
        }

        if (preg_match('/\b(next|another|continue|more lesson)\b/u', $text)) {
            return "Next up: polite requests. “Naomba …” (nah-OHM-bah) means “May I have …” or “I would like …”.\n\nTry: “Naomba chai, tafadhali.” — I would like tea, please.\n\nWhat would you like to practise next: greetings, food, or getting around?";
        }

        if (preg_match('/\b(emergency|help|doctor|hospital|police|lost|danger)\b/u', $text)) {
            return "If you need help, these phrases are useful:\n\n• Nisaidie, tafadhali! (nee-sah-EE-dee, tah-fah-DHAH-lee) — Please help me!\n• Nahitaji daktari. (nah-hee-TAH-jee dahk-TAH-ree) — I need a doctor.\n• Nimepotea. (nee-meh-poh-TEH-ah) — I am lost.\n\nFor an immediate emergency, contact local emergency services or ask someone nearby for help.";
        }

        return "Karibu! (kah-REE-boo — welcome!) I'm your Kiswahili practice tutor. Ask me about greetings, introductions, food, directions, polite phrases, or emergency phrases. You can also say “quiz me” or “next lesson.”\n\nHere's your first useful phrase: “Habari?” means “How are you?” A friendly reply is “Nzuri, asante” — “Fine, thank you.”";
    }
}
