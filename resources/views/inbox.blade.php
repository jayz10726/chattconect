@extends('layouts.app')
@section('content')
<section class="mb-5 rounded-2xl border border-amber-300/25 bg-gradient-to-br from-slate-900 to-[#111827] p-5 shadow-lg shadow-black/20 sm:p-6">
    <div class="flex items-start gap-3">
        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl border border-amber-300/20 bg-amber-300/10 text-xl">🔒</span>
        <div class="min-w-0 flex-1">
            @if($aiChatsActivated)
                <p class="text-sm font-bold text-emerald-300">AI chats unlocked</p>
                <p class="mt-1 text-sm leading-6 text-slate-300">Your account is activated. All chat partners are ready whenever you are.</p>
            @else
                <p class="text-sm font-bold text-amber-300">Chats locked — activate to start chatting</p>
                <p class="mt-1 text-sm leading-6 text-slate-300">{{ $aiPersonas->count() }} practice partners are waiting. Pay once to unlock all chats.</p>
                <p class="mt-3 text-3xl font-black text-white">KSh {{ number_format($amountKobo / 100, 2) }}</p>
                <p class="mt-1 text-xs text-slate-400">One-time account activation · all chats unlock forever</p>
                @if($paystackConfigured)
                    <form method="POST" action="{{ route('paystack.ai-practice.activate') }}" class="mt-4">
                        @csrf
                        <button class="w-full rounded-xl bg-amber-300 px-5 py-3.5 font-extrabold text-slate-950 shadow-lg shadow-amber-950/20 transition hover:bg-amber-200">
                            🔒 Activate Account — KSh {{ number_format($amountKobo / 100, 2) }}
                        </button>
                    </form>
                    <p class="mt-2 text-center text-xs text-slate-500">Secure Paystack checkout · chats unlock after payment confirmation</p>
                @else
                    <div role="status" class="mt-4 rounded-xl border border-amber-300/20 bg-amber-300/10 p-4 text-sm leading-6 text-amber-100">
                        Online checkout is unavailable until the site administrator configures Paystack.
                    </div>
                @endif
            @endif
        </div>
    </div>
</section>

<div class="mb-3 flex flex-wrap items-end justify-between gap-3">
    <div>
        <p class="text-sm font-semibold text-cyan-300">Your conversations</p>
        <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-white">Chat sessions</h1>
    </div>
    <span class="rounded-full border border-blue-400/20 bg-blue-400/10 px-3 py-1 text-xs font-bold text-blue-200">{{ $aiPersonas->count() }} chats</span>
</div>
<section id="ai-practice" class="mb-8">
    <div class="mb-3">
        <h2 class="text-xl font-bold text-white">Available chat to earn partners 🔒</h2>
        <p class="mt-1 text-sm leading-6 text-slate-400">Tap a character to open the chat. Activate once to unlock every conversation to start earning.</p>
    </div>
    <div>
        @foreach($aiPersonas as $persona)
            @php $personaUnlocked = $unlockedAiPersonaSlugs->contains($persona['slug']); @endphp
            <a href="{{ route('ai-practice.show', $persona['slug']) }}" class="relative mb-3 flex min-h-24 items-center gap-4 overflow-hidden rounded-2xl border {{ $personaUnlocked ? 'border-blue-400/30 bg-[#0b1120] hover:border-blue-500/60' : 'border-slate-700 bg-[#0b1120]' }} p-4 transition hover:bg-[#10192b]">
                <div class="flex min-w-0 flex-1 items-center gap-4 {{ $personaUnlocked ? '' : 'select-none blur-sm' }}">
                    <div class="grid h-12 w-12 flex-none place-items-center rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 text-xl text-white">{{ $persona['flag'] }}</div>
                    <div class="min-w-0">
                        <strong class="text-slate-100">{{ $persona['name'] }}</strong>
                        <p class="mt-1 text-sm text-slate-400">{{ $persona['country'] }} · learning Kiswahili · interested in {{ $persona['interest'] }}</p>
                    </div>
                </div>
                @if($personaUnlocked)
                    <span class="shrink-0 rounded-lg border border-blue-400/20 bg-blue-400/10 px-3 py-2 text-xs font-bold text-blue-100">Open chat →</span>
                @else
                    <span class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 rounded-lg border border-amber-300/40 bg-slate-900/95 px-4 py-2 text-xs font-extrabold text-amber-200 shadow-lg">🔒 Unlock to Chat</span>
                @endif
            </a>
        @endforeach
    </div>
</section>
@endsection
