@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-5xl">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <a href="{{ route('home') }}" class="text-sm font-semibold text-blue-300 hover:text-blue-200">← Back to explore</a>
            <h1 class="mt-3 text-3xl font-black tracking-tight text-white sm:text-4xl">Your Kiswahili tutor</h1>
            <p class="mt-2 text-slate-400">Practise useful phrases for your trip to Kenya, one friendly chat at a time.</p>
        </div>
        <span class="inline-flex items-center gap-2 rounded-full border border-blue-400/20 bg-blue-400/10 px-4 py-2 text-sm font-semibold text-blue-200">
            <span class="h-2 w-2 rounded-full bg-blue-400"></span>
            {{ config('services.openai.key') ? 'AI tutor online' : 'Ready to practise' }}
        </span>
    </div>

    <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,1fr)_280px]">
        <section class="overflow-hidden rounded-2xl border border-slate-800 bg-[#0b1120] shadow-xl shadow-black/20">
            <div class="flex items-center gap-3 border-b border-slate-800 bg-[#0d1527] px-5 py-4 text-white sm:px-6">
                <div class="grid h-11 w-11 place-items-center rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 text-xl text-white">✦</div>
                <div>
                    <h2 class="font-extrabold">Mwalimu · your friendly guide</h2>
                    <p class="text-xs text-slate-400">Ask anything. Make mistakes. Keep going.</p>
                </div>
            </div>

            <div id="transcript" aria-live="polite" class="flex h-[52vh] min-h-80 flex-col gap-4 overflow-y-auto bg-[#080d19] p-4 sm:p-6">
                @forelse($messages as $message)
                    <div class="max-w-[88%] whitespace-pre-wrap rounded-2xl px-4 py-3 leading-relaxed {{ $message['role'] === 'user' ? 'self-end rounded-br-md bg-blue-600 text-white' : 'self-start rounded-bl-md border border-slate-800 bg-[#111a2b] text-slate-200' }}">{{ $message['content'] }}</div>
                @empty
                    <div class="max-w-[88%] self-start rounded-2xl rounded-bl-md border border-slate-800 bg-[#111a2b] px-4 py-3 leading-relaxed text-slate-200">
                        <p class="font-bold text-blue-300">Karibu! Welcome to your first lesson.</p>
                        <p class="mt-2">In Kenya, you can greet someone with <strong>“Habari?”</strong> (How are you?). A friendly reply is <strong>“Nzuri, asante”</strong> (Fine, thank you).</p>
                        <p class="mt-2 text-sm text-slate-400">What would you like to practise today?</p>
                    </div>
                @endforelse
            </div>

            <div id="tutor-error" role="alert" class="mx-4 mt-3 hidden rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm font-medium text-rose-200 sm:mx-6"></div>
            <form id="tutor-form" data-url="{{ route('tutor.reply') }}" class="border-t border-slate-800 bg-[#0b1120] p-4 sm:p-5">
                <label for="tutor-message" class="sr-only">Your message to the Kiswahili tutor</label>
                <div class="flex items-end gap-2 rounded-xl border border-slate-700 bg-[#080d19] p-2 transition focus-within:border-blue-500 focus-within:ring-4 focus-within:ring-blue-500/10">
                    <textarea id="tutor-message" name="message" rows="1" maxlength="1000" required placeholder="Ask a question or try a phrase…" class="max-h-32 min-h-11 flex-1 resize-y bg-transparent px-3 py-3 text-slate-100 outline-none placeholder:text-slate-500"></textarea>
                    <button id="tutor-send" class="shrink-0 rounded-lg bg-blue-600 px-5 py-3 font-bold text-white transition hover:bg-blue-500 disabled:cursor-wait disabled:opacity-60">Send</button>
                </div>
                <p class="mt-2 px-1 text-xs text-slate-500">
                    @if(config('services.openai.key'))
                        AI replies use OpenAI; messages you send are shared with that provider.
                    @else
                        Practice is private to your session. Add an OpenAI API key to enable open-ended AI replies.
                    @endif
                </p>
            </form>
        </section>

        <aside class="space-y-4">
            <div class="rounded-2xl border border-slate-800 bg-[#0b1120] p-5">
                <h2 class="font-extrabold text-slate-100">Pick a quick lesson</h2>
                <p class="mt-1 text-sm text-slate-400">Tap a topic to start practising.</p>
                <div class="mt-4 flex flex-wrap gap-2 lg:flex-col">
                    <button type="button" data-prompt="Teach me greetings in Kiswahili" class="rounded-lg border border-slate-800 bg-[#10192b] px-4 py-2 text-sm font-semibold text-slate-300 transition hover:border-blue-500/40 hover:bg-blue-500/10 hover:text-blue-200 lg:text-left">👋 Greetings</button>
                    <button type="button" data-prompt="Help me introduce myself in Kiswahili" class="rounded-lg border border-slate-800 bg-[#10192b] px-4 py-2 text-sm font-semibold text-slate-300 transition hover:border-blue-500/40 hover:bg-blue-500/10 hover:text-blue-200 lg:text-left">😊 Introductions</button>
                    <button type="button" data-prompt="Teach me useful Kiswahili for ordering food" class="rounded-lg border border-slate-800 bg-[#10192b] px-4 py-2 text-sm font-semibold text-slate-300 transition hover:border-blue-500/40 hover:bg-blue-500/10 hover:text-blue-200 lg:text-left">🍲 Food &amp; drinks</button>
                    <button type="button" data-prompt="Teach me how to ask for directions in Kiswahili" class="rounded-lg border border-slate-800 bg-[#10192b] px-4 py-2 text-sm font-semibold text-slate-300 transition hover:border-blue-500/40 hover:bg-blue-500/10 hover:text-blue-200 lg:text-left">🚌 Getting around</button>
                    <button type="button" data-prompt="Give me a Kiswahili quiz" class="rounded-lg border border-slate-800 bg-[#10192b] px-4 py-2 text-sm font-semibold text-slate-300 transition hover:border-blue-500/40 hover:bg-blue-500/10 hover:text-blue-200 lg:text-left">🧠 Quiz me</button>
                </div>
            </div>
            <div class="rounded-2xl border border-blue-400/20 bg-gradient-to-br from-blue-500/15 to-indigo-500/10 p-5 text-slate-100">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-300">Phrase of the day</p>
                <p class="mt-3 text-2xl font-black">Asante sana</p>
                <p class="mt-1 text-sm font-medium text-slate-400">ah-SAHN-teh SAH-nah</p>
                <p class="mt-3 text-sm text-slate-300">“Thank you very much.”</p>
            </div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const form = document.getElementById('tutor-form');
    const input = document.getElementById('tutor-message');
    const transcript = document.getElementById('transcript');
    const errorBox = document.getElementById('tutor-error');
    const sendButton = document.getElementById('tutor-send');
    const csrf = document.querySelector('meta[name=csrf-token]').content;

    function addMessage(text, role) {
        const message = document.createElement('div');
        message.className = 'max-w-[88%] whitespace-pre-wrap rounded-2xl px-4 py-3 leading-relaxed ' +
            (role === 'user'
                ? 'self-end rounded-br-md bg-blue-600 text-white'
                : 'self-start rounded-bl-md border border-slate-800 bg-[#111a2b] text-slate-200');
        message.textContent = text;
        transcript.appendChild(message);
        transcript.scrollTop = transcript.scrollHeight;
    }

    async function sendMessage(text) {
        const message = text.trim();
        if (!message || sendButton.disabled) return;

        errorBox.textContent = '';
        errorBox.classList.add('hidden');
        addMessage(message, 'user');
        input.value = '';
        sendButton.disabled = true;
        sendButton.textContent = '…';

        try {
            const response = await fetch(form.dataset.url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ message })
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'The tutor could not reply. Please try again.');
            addMessage(data.reply, 'assistant');
        } catch (error) {
            errorBox.textContent = error.message || 'Could not reach the tutor. Please try again.';
            errorBox.classList.remove('hidden');
            input.value = message;
        } finally {
            sendButton.disabled = false;
            sendButton.textContent = 'Send';
            input.focus();
        }
    }

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        sendMessage(input.value);
    });

    document.querySelectorAll('[data-prompt]').forEach((button) => {
        button.addEventListener('click', () => sendMessage(button.dataset.prompt));
    });

    transcript.scrollTop = transcript.scrollHeight;
</script>
@endpush
