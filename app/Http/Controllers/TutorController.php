<?php

namespace App\Http\Controllers;

use App\Services\KiswahiliTutor;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use UnexpectedValueException;

class TutorController extends Controller
{
    public function show(Request $request)
    {
        return view('tutor', ['messages' => $request->session()->get('tutor_messages', [])]);
    }

    public function reply(Request $request, KiswahiliTutor $tutor)
    {
        $validated = $request->validate(['message' => 'required|string|max:1000']);
        $history = $request->session()->get('tutor_messages', []);

        try {
            $answer = $tutor->reply($validated['message'], $history);
        } catch (ConnectionException|RequestException|UnexpectedValueException $exception) {
            Log::warning('Kiswahili AI tutor request failed.', ['exception' => $exception]);

            return response()->json([
                'message' => 'The AI tutor is temporarily unavailable. Please try again in a moment.',
            ], 503);
        }

        $history[] = ['role' => 'user', 'content' => $validated['message']];
        $history[] = ['role' => 'assistant', 'content' => $answer];
        $request->session()->put('tutor_messages', array_slice($history, -20));

        return response()->json(['reply' => $answer]);
    }
}
