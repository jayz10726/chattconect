@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-4xl">
    <a href="{{ route('inbox') }}#ai-practice" class="text-sm font-semibold text-blue-300 hover:text-blue-200">← Back to messages</a>
    <section class="mt-4 overflow-hidden rounded-2xl border border-slate-800 bg-[#0b1120] shadow-xl shadow-black/20">
        <div class="flex flex-wrap items-center gap-4 border-b border-slate-800 bg-[#0d1527] px-5 py-5 text-white sm:px-7">
            <div class="grid h-14 w-14 place-items-center rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-2xl">{{ $persona['flag'] }}</div>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-2xl font-black tracking-tight">{{ $persona['name'] }}</h1>
                    <span class="rounded-full border border-blue-400/20 bg-blue-400/10 px-2.5 py-1 text-[11px] font-bold text-blue-200">AI practice character</span>
                </div>
                <p class="mt-1 text-sm text-slate-400">{{ $persona['country'] }} · learning Kiswahili for a trip to Kenya</p>
            </div>
            @if($unlocked)
                <span class="rounded-full border border-blue-400/20 bg-blue-400/10 px-3 py-1.5 text-xs font-semibold text-blue-200">Kiswahili practice</span>
            @endif
        </div>

        @unless($unlocked)
            <div class="p-6 sm:p-8">
                <div class="rounded-2xl border border-blue-400/20 bg-blue-500/5 p-5">
                    <p class="text-sm font-bold uppercase tracking-[0.14em] text-blue-200">Account activation · unlock every AI chat</p>
                    <p class="mt-3 text-3xl font-black text-white">KSh {{ number_format($amountKobo / 100, 2) }}</p>
                    <p class="mt-2 text-sm leading-6 text-slate-300">Pay once to activate your account and unlock all fictional AI chat partners, including {{ $persona['name'] }}.</p>
                </div>

                @if($paystackConfigured)
                    <form method="POST" action="{{ route('paystack.ai-practice.activate') }}" class="mt-5">
                        @csrf
                        <button class="w-full rounded-xl bg-amber-300 px-5 py-3.5 font-extrabold text-slate-950 shadow-lg shadow-amber-900/20 transition hover:bg-amber-200">🔒 Activate Account — KSh {{ number_format($amountKobo / 100, 2) }}</button>
                    </form>
                @else
                    <div role="status" class="mt-5 rounded-xl border border-amber-300/20 bg-amber-300/10 p-4 text-sm leading-6 text-amber-100">
                        Paystack is not configured, so checkout is unavailable. The site administrator must add a rotated <code class="rounded bg-black/20 px-1.5 py-0.5">PAYSTACK_SECRET_KEY</code> to the private hosting environment.
                    </div>
                @endif
            </div>
        @else
            <div id="ai-transcript" aria-live="polite" class="flex h-[58vh] min-h-80 flex-col gap-3 overflow-y-auto bg-[#080d19] p-4 sm:p-6">
                @forelse($messages as $message)
                    <div class="max-w-[80%] whitespace-pre-wrap break-words rounded-2xl px-4 py-3 leading-relaxed {{ $message->speaker === 'user' ? 'self-end rounded-br-md bg-blue-600 text-white' : 'self-start rounded-bl-md border border-slate-800 bg-[#111a2b] text-slate-200' }}">
                        @if($message->speaker === 'assistant')<span class="mb-1 block text-xs font-bold text-blue-300">{{ $persona['name'] }} · AI</span>@endif
                        {{ $message->body }}
                    </div>
                @empty
                    <div class="max-w-[80%] self-start rounded-2xl rounded-bl-md border border-slate-800 bg-[#111a2b] px-4 py-3 leading-relaxed text-slate-200">
                        <span class="mb-1 block text-xs font-bold text-blue-300">{{ $persona['name'] }} · AI practice character</span>
                        Hi! I’m practising Kiswahili for my Kenya trip. Could you teach me a friendly way to say “hello”?
                    </div>
                @endforelse
            </div>
            <div id="ai-error" role="alert" class="mx-4 mt-3 hidden rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm text-rose-200 sm:mx-6"></div>
            <form id="ai-form" data-url="{{ route('ai-practice.reply', $persona['slug']) }}" class="border-t border-slate-800 bg-[#0b1120] p-4 sm:p-5">
                <label for="ai-message" class="sr-only">Message the AI Kiswahili learner</label>
                <div class="flex gap-2">
                    <input id="ai-message" autocomplete="off" maxlength="1000" required placeholder="Write a message…" class="min-w-0 flex-1 rounded-xl border border-slate-700 bg-[#080d19] px-4 py-3 text-slate-100 outline-none transition placeholder:text-slate-500 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    <button id="ai-send" class="rounded-xl bg-blue-600 px-5 py-3 font-bold text-white transition hover:bg-blue-500 disabled:cursor-wait disabled:opacity-60">Send</button>
                </div>
                <p class="mt-2 px-1 text-xs text-slate-500">
                    @if($openAiConfigured)
                        Replies are generated by OpenAI. Messages you send are shared with that provider.
                    @else
                        Scripted offline roleplay is active. Set <code>OPENAI_API_KEY</code> privately for open-ended AI replies.
                    @endif
                </p>
            </form>
        @endunless
    </section>
</div>
@endsection

@if($unlocked)
    @push('scripts')
    <script>
        const form = document.getElementById('ai-form');
        const input = document.getElementById('ai-message');
        const transcript = document.getElementById('ai-transcript');
        const errorBox = document.getElementById('ai-error');
        const sendButton = document.getElementById('ai-send');
        const csrf = document.querySelector('meta[name=csrf-token]').content;

        function addMessage(text, speaker) {
            const message = document.createElement('div');
            message.className = 'max-w-[80%] whitespace-pre-wrap break-words rounded-2xl px-4 py-3 leading-relaxed ' +
                (speaker === 'user'
                    ? 'self-end rounded-br-md bg-blue-600 text-white'
                    : 'self-start rounded-bl-md border border-slate-800 bg-[#111a2b] text-slate-200');
            if (speaker === 'assistant') {
                const label = document.createElement('span');
                label.className = 'mb-1 block text-xs font-bold text-blue-300';
                label.textContent = @json($persona['name'].' · AI');
                message.appendChild(label);
            }
            const body = document.createElement('span');
            body.textContent = text;
            message.appendChild(body);
            transcript.appendChild(message);
            transcript.scrollTop = transcript.scrollHeight;
        }

        async function sendMessage(text) {
            const body = text.trim();
            if (!body || sendButton.disabled) return;

            errorBox.textContent = '';
            errorBox.classList.add('hidden');
            addMessage(body, 'user');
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
                    body: JSON.stringify({ message: body })
                });
                const data = await response.json();
                if (!response.ok) throw new Error(data.message || 'The AI could not reply. Please try again.');
                addMessage(data.reply, 'assistant');
            } catch (error) {
                errorBox.textContent = error.message || 'Could not reach the AI partner. Please try again.';
                errorBox.classList.remove('hidden');
                input.value = body;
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

        transcript.scrollTop = transcript.scrollHeight;
    </script>
    @endpush
@endif
