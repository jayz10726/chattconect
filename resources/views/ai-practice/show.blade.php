@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-5xl px-2 sm:px-4">

    <a href="{{ route('inbox') }}#ai-practice"
       class="mb-3 inline-block text-sm font-semibold text-blue-300 hover:text-blue-200">
        ← Back to messages
    </a>

    <section class="overflow-hidden rounded-2xl border border-slate-700 bg-[#0b141a] shadow-2xl">

        {{-- CHAT HEADER --}}
        <div class="flex items-center gap-3 border-b border-white/10 bg-[#202c33] px-4 py-3 sm:px-6">

            <div class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-gradient-to-br from-emerald-500 to-teal-700 text-xl">
                {{ $persona['flag'] }}
            </div>

            <div class="min-w-0 flex-1">

                <h1 class="truncate text-base font-bold text-white">
                    {{ $persona['name'] }}
                </h1>

                <p class="text-xs text-slate-400">
                    From {{ $persona['country'] }}
                    <span class="text-emerald-400"> · Kiswahili learner</span>
                </p>

            </div>

            @if($unlocked)
                <div class="flex items-center gap-2 text-xs text-emerald-400">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    Online
                </div>
            @endif

        </div>


        {{-- PAYMENT SECTION --}}
        @unless($unlocked)

            <div class="bg-[#0b141a] p-6 sm:p-8">

                <div class="rounded-2xl border border-emerald-400/20 bg-emerald-500/5 p-5">

                    <p class="text-sm font-bold uppercase tracking-wider text-emerald-300">
                        Account activation
                    </p>

                    <p class="mt-3 text-3xl font-black text-white">
                        KSh {{ number_format($amountKobo / 100, 2) }}
                    </p>

                    <p class="mt-2 text-sm leading-6 text-slate-300">
                        Pay once to activate your account and unlock all practice partners to earn, including {{ $persona['name'] }}.
                    </p>

                </div>

                @if($paystackConfigured)

                    <form method="POST" action="{{ route('paystack.ai-practice.activate') }}" class="mt-5">
                        @csrf

                        <button class="w-full rounded-xl bg-emerald-500 px-5 py-3.5 font-extrabold text-white transition hover:bg-emerald-400">
                            🔒 Activate Account — KSh {{ number_format($amountKobo / 100, 2) }}
                        </button>
                    </form>

                @else

                    <div role="status" class="mt-5 rounded-xl border border-amber-300/20 bg-amber-300/10 p-4 text-sm text-amber-100">
                        Paystack is not configured. The site administrator must configure PAYSTACK_SECRET_KEY.
                    </div>

                @endif

            </div>

        @else


            {{-- CHAT BODY --}}
            <div class="chat-wallpaper relative">

                <div id="ai-transcript"
                     aria-live="polite"
                     aria-label="Chat messages"
                     class="relative flex h-[65vh] min-h-[380px] flex-col gap-3 overflow-y-auto p-3 sm:p-6">

                    {{-- DATE DIVIDER --}}
                    <div class="sticky top-0 z-10 mx-auto mb-2 rounded-lg bg-[#182229]/90 px-4 py-1.5 text-xs text-slate-300 shadow">
                        Today
                    </div>


                    @forelse($messages as $message)

                        <div class="flex w-full {{ $message->speaker === 'user' ? 'justify-end' : 'justify-start' }}">

                            <div class="message-bubble max-w-[88%] break-words rounded-xl px-3 py-2 shadow sm:max-w-[75%]
                                {{ $message->speaker === 'user'
                                    ? 'rounded-tr-none bg-[#005c4b] text-white'
                                    : 'rounded-tl-none bg-[#202c33] text-slate-100' }}">

                                @if($message->speaker === 'assistant')
                                    <p class="mb-1 text-xs font-bold text-emerald-300">
                                        {{ $persona['name'] }}
                                    </p>
                                @endif

                                <p class="whitespace-pre-wrap text-sm leading-relaxed">{{ $message->body }}</p>

                                <div class="mt-1 flex justify-end">
                                    <span class="text-[10px] text-slate-400">
                                        {{ $message->created_at->format('H:i') }}

                                        @if($message->speaker === 'user')
                                            <span class="ml-1 text-emerald-300">✓✓</span>
                                        @endif
                                    </span>
                                </div>

                            </div>

                        </div>

                    @empty

                        {{-- FIRST MESSAGE --}}
                        <div class="flex w-full justify-start">

                            <div class="max-w-[88%] rounded-xl rounded-tl-none bg-[#202c33] px-3 py-3 text-slate-100 shadow sm:max-w-[75%]">

                                <p class="mb-1 text-xs font-bold text-emerald-300">
                                    {{ $persona['name'] }}
                                </p>

                                <p class="text-sm leading-relaxed">
                                    Hi! My name is {{ $persona['name'] }}. I'm from {{ $persona['country'] }}. I've always wanted to learn Kiswahili. Would you mind teaching me a few words?
                                </p>

                                <div class="mt-1 text-right text-[10px] text-slate-400">
                                    {{ now()->format('H:i') }}
                                </div>

                            </div>

                        </div>

                    @endforelse


                    {{-- TYPING INDICATOR --}}
                    <div id="typing-indicator" class="hidden w-full justify-start">

                        <div class="flex items-center gap-3 rounded-xl rounded-tl-none bg-[#202c33] px-4 py-3 shadow">

                            <div class="flex gap-1">

                                <span class="typing-dot"></span>
                                <span class="typing-dot"></span>
                                <span class="typing-dot"></span>

                            </div>

                            <span class="text-xs text-slate-400">
                                {{ $persona['name'] }} is typing...
                            </span>

                        </div>

                    </div>

                </div>

            </div>

            <dialog id="chat-earning-popup"
                    aria-labelledby="chat-earning-title"
                    class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl border border-emerald-300/30 bg-[#111d35] p-0 text-white shadow-2xl backdrop:bg-black/70">
                <div class="p-6 text-center">
                    <div class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-emerald-400/10 text-3xl" aria-hidden="true">🎉</div>
                    <h2 id="chat-earning-title" class="mt-4 text-2xl font-extrabold text-emerald-200">
                        <span id="chat-earning-amount">KSh 30.00</span> earned!
                    </h2>
                    <p class="mt-2 text-sm leading-6 text-slate-300">You completed 6 chats with this partner. Your reward has been added to your wallet.</p>
                    <button id="close-chat-earning-popup" type="button" class="mt-5 w-full rounded-xl bg-emerald-500 px-4 py-3 font-bold text-white transition hover:bg-emerald-400">
                        Continue chatting
                    </button>
                </div>
            </dialog>


            {{-- ERROR MESSAGE --}}
            <div id="ai-error"
                 role="alert"
                 class="mx-3 mt-2 hidden rounded-xl border border-red-400/20 bg-red-400/10 px-4 py-3 text-sm text-red-200">
            </div>


            {{-- MESSAGE INPUT --}}
            <form id="ai-form"
                  data-url="{{ route('ai-practice.reply', $persona['slug']) }}"
                  class="border-t border-white/10 bg-[#202c33] p-3 sm:p-4">

                <div class="flex items-end gap-2">

                    <div class="flex min-w-0 flex-1 items-center rounded-full bg-[#2a3942] px-4">

                        <input
                            id="ai-message"
                            autocomplete="off"
                            maxlength="1000"
                            required
                            placeholder="Type a message..."
                            class="min-w-0 flex-1 border-0 bg-transparent py-3.5 text-sm text-white outline-none placeholder:text-slate-400 focus:ring-0"
                        >

                    </div>

                    <button
                        id="ai-send"
                        type="submit"
                        aria-label="Send message"
                        class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-[#00a884] text-white transition hover:bg-[#06cf9c] disabled:cursor-wait disabled:opacity-50">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="21"
                             height="21"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="m22 2-7 20-4-9-9-4Z"/>
                            <path d="M22 2 11 13"/>

                        </svg>

                    </button>

                </div>

                <p class="mt-2 text-center text-[10px] text-slate-500">
                    Enjoy your Kiswahili conversation 🌍
                </p>

            </form>

        @endunless

    </section>

</div>


{{-- CHAT STYLES --}}
<style>

    .chat-wallpaper {
        background-color: #0b141a;
        background-image:
            radial-gradient(circle at 20% 20%, rgba(255,255,255,.025) 1px, transparent 1px),
            radial-gradient(circle at 80% 80%, rgba(255,255,255,.025) 1px, transparent 1px);
        background-size: 30px 30px;
    }

    .message-bubble {
        overflow-wrap: anywhere;
        animation: messageAppear .18s ease-out;
    }

    @keyframes messageAppear {
        from {
            opacity: 0;
            transform: translateY(5px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .typing-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #aebac1;
        animation: typingBounce 1.2s infinite ease-in-out;
    }

    .typing-dot:nth-child(2) {
        animation-delay: .15s;
    }

    .typing-dot:nth-child(3) {
        animation-delay: .3s;
    }

    @keyframes typingBounce {
        0%, 60%, 100% {
            transform: translateY(0);
            opacity: .5;
        }

        30% {
            transform: translateY(-5px);
            opacity: 1;
        }
    }

    #ai-transcript::-webkit-scrollbar {
        width: 5px;
    }

    #ai-transcript::-webkit-scrollbar-thumb {
        background: #37474f;
        border-radius: 10px;
    }

</style>

@endsection


{{-- CHAT JAVASCRIPT --}}
@if($unlocked)

@push('scripts')

<script>

    const form = document.getElementById('ai-form');
    const input = document.getElementById('ai-message');
    const transcript = document.getElementById('ai-transcript');
    const errorBox = document.getElementById('ai-error');
    const sendButton = document.getElementById('ai-send');
    const typingIndicator = document.getElementById('typing-indicator');
    const earningPopup = document.getElementById('chat-earning-popup');
    const earningAmount = document.getElementById('chat-earning-amount');
    const closeEarningPopup = document.getElementById('close-chat-earning-popup');

    const csrf = document.querySelector('meta[name=csrf-token]').content;

    const characterName = @json($persona['name']);


    // Scroll to the latest message.
    function scrollToBottom() {
        transcript.scrollTop = transcript.scrollHeight;
    }


    // Format message time.
    function currentTime() {
        return new Date().toLocaleTimeString([], {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        });
    }


    // Add a message bubble.
    function addMessage(text, speaker) {

        const wrapper = document.createElement('div');

        wrapper.className =
            'flex w-full ' +
            (speaker === 'user' ? 'justify-end' : 'justify-start');


        const bubble = document.createElement('div');

        bubble.className =
            'message-bubble max-w-[88%] break-words rounded-xl px-3 py-2 shadow sm:max-w-[75%] ' +
            (speaker === 'user'
                ? 'rounded-tr-none bg-[#005c4b] text-white'
                : 'rounded-tl-none bg-[#202c33] text-slate-100');


        if (speaker === 'assistant') {

            const label = document.createElement('p');

            label.className = 'mb-1 text-xs font-bold text-emerald-300';

            label.textContent = characterName;

            bubble.appendChild(label);

        }


        const body = document.createElement('p');

        body.className = 'whitespace-pre-wrap text-sm leading-relaxed';

        body.textContent = text;

        bubble.appendChild(body);


        const footer = document.createElement('div');

        footer.className = 'mt-1 flex justify-end';

        const time = document.createElement('span');

        time.className = 'text-[10px] text-slate-400';

        time.textContent = currentTime();

        if (speaker === 'user') {
            time.textContent += ' ✓✓';
        }

        footer.appendChild(time);

        bubble.appendChild(footer);

        wrapper.appendChild(bubble);

        transcript.appendChild(wrapper);

        scrollToBottom();

    }


    // Show typing indicator.
    function showTyping() {

        typingIndicator.classList.remove('hidden');

        typingIndicator.classList.add('flex');

        scrollToBottom();

    }


    // Hide typing indicator.
    function hideTyping() {

        typingIndicator.classList.add('hidden');

        typingIndicator.classList.remove('flex');

    }


    // Send a message.
    async function sendMessage(text) {

        const body = text.trim();

        if (!body || sendButton.disabled) return;


        errorBox.textContent = '';

        errorBox.classList.add('hidden');


        // Display the user's message immediately.
        addMessage(body, 'user');

        input.value = '';

        sendButton.disabled = true;


        // Show typing animation while Gemini responds.
        showTyping();


        try {

            const response = await fetch(form.dataset.url, {

                method: 'POST',

                headers: {

                    'X-CSRF-TOKEN': csrf,

                    'Accept': 'application/json',

                    'Content-Type': 'application/json'

                },

                body: JSON.stringify({

                    message: body

                })

            });


            const data = await response.json();


            if (!response.ok) {

                throw new Error(
                    data.message || 'Your practice partner could not reply. Please try again.'
                );

            }


            // Hide typing animation.
            hideTyping();


            // Display character response.
            addMessage(data.reply, 'assistant');

            if (data.earning?.amount_kobo > 0) {
                earningAmount.textContent =
                    `KSh ${(data.earning.amount_kobo / 100).toFixed(2)}`;
                earningPopup.showModal();
            }


        } catch (error) {

            hideTyping();

            errorBox.textContent =
                error.message || 'Could not reach your practice partner. Please try again.';

            errorBox.classList.remove('hidden');

            input.value = body;

        } finally {

            hideTyping();

            sendButton.disabled = false;

            if (!earningPopup.open) {
                input.focus();
            }

            scrollToBottom();

        }

    }


    // Handle form submission.
    form.addEventListener('submit', function(event) {

        event.preventDefault();

        sendMessage(input.value);

    });

    closeEarningPopup.addEventListener('click', function() {
        earningPopup.close();
    });

    earningPopup.addEventListener('close', function() {
        input.focus();
    });


    // Initial scroll.
    scrollToBottom();

</script>

@endpush

@endif