@extends('layouts.app')
@section('title', 'ChatEarn | Speak Kiswahili with confidence')
@section('content')
@guest
    @php
        $activationPrice = number_format(config('chatearn.chat_unlock_amount_kobo') / 100, 2);
    @endphp
    <section class="relative isolate overflow-hidden rounded-[2rem] border border-slate-800 bg-[#0b1322] px-5 py-10 shadow-2xl shadow-black/20 sm:px-8 sm:py-14 lg:px-12 lg:py-16">
        <div class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_12%_0%,rgba(20,184,166,0.17),transparent_45%),radial-gradient(ellipse_at_100%_80%,rgba(59,130,246,0.14),transparent_45%)]"></div>
        <div class="pointer-events-none absolute -right-20 -top-20 -z-10 h-72 w-72 rounded-full bg-teal-400/10 blur-3xl"></div>
        <div class="grid items-center gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:gap-12">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-teal-300/20 bg-teal-300/[0.08] px-3.5 py-2 text-xs font-semibold tracking-wide text-teal-200 sm:text-sm">
                    <span class="h-2 w-2 rounded-full bg-teal-300 shadow-[0_0_12px_rgba(94,234,212,0.8)]"></span>
                    A little Kiswahili goes a long way
                </span>
                <h1 class="mt-6 text-4xl font-black leading-[1.08] tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Kenya is calling.<br>
                    <span class="bg-gradient-to-r from-teal-200 via-cyan-300 to-blue-400 bg-clip-text text-transparent">Say “Jambo.”</span>
                </h1>
                <p class="mt-5 max-w-xl text-base leading-7 text-slate-300 sm:text-lg sm:leading-8">
                    Get comfortable with Kiswahili before you go. Practise real-life moments with a friendly AI tutor and fictional chat partners, one conversation at a time.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a href="{{ route('register') }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-teal-300 px-6 py-3 font-bold text-slate-950 shadow-lg shadow-teal-950/30 transition hover:-translate-y-0.5 hover:bg-teal-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-200">
                        Start practising <span aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex min-h-12 items-center justify-center rounded-xl border border-slate-700 bg-slate-950/40 px-6 py-3 font-semibold text-slate-100 transition hover:border-slate-500 hover:bg-slate-800/70 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-300">
                        I already have an account
                    </a>
                </div>
                <p class="mt-4 text-xs leading-5 text-slate-400">
                    Free to explore. One-time KSh {{ $activationPrice }} activation unlocks every AI chat.
                </p>
                <div class="mt-7 flex flex-wrap gap-2 text-xs font-medium text-slate-300">
                    <span class="rounded-full border border-slate-700/80 bg-slate-900/70 px-3 py-1.5">🇰🇪 Made for your Kenya journey</span>
                    <span class="rounded-full border border-slate-700/80 bg-slate-900/70 px-3 py-1.5">💬 Learn by doing</span>
                    <span class="rounded-full border border-slate-700/80 bg-slate-900/70 px-3 py-1.5">✨ Go at your own pace</span>
                </div>
            </div>

            <div class="mx-auto w-full max-w-md lg:max-w-none">
                <div class="relative rounded-[1.75rem] border border-white/10 bg-slate-950/75 p-4 shadow-2xl shadow-black/30 sm:p-5">
                    <div class="absolute -inset-3 -z-10 rounded-[2rem] bg-gradient-to-br from-teal-400/20 via-blue-500/10 to-indigo-500/20 blur-2xl"></div>
                    <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                        <div class="flex items-center gap-3">
                            <span class="grid h-11 w-11 place-items-center rounded-2xl bg-gradient-to-br from-teal-300 to-cyan-500 text-xl shadow-lg shadow-teal-950/40" aria-hidden="true">👋</span>
                            <div>
                                <p class="font-bold text-white">A quick hello</p>
                                <p class="mt-0.5 text-xs text-slate-400">A sample practice moment</p>
                            </div>
                        </div>
                        <span class="rounded-full border border-emerald-300/15 bg-emerald-300/[0.08] px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wide text-emerald-200">Practice</span>
                    </div>
                    <div class="space-y-4 py-5">
                        <div class="max-w-[88%] rounded-2xl rounded-tl-md border border-slate-800 bg-slate-900 px-4 py-3">
                            <p class="text-sm leading-6 text-slate-200">Habari! Unaitwa nani?</p>
                            <p class="mt-1 text-xs text-slate-500">Hello! What is your name?</p>
                        </div>
                        <div class="ml-auto max-w-[88%] rounded-2xl rounded-tr-md border border-teal-300/15 bg-teal-300/[0.1] px-4 py-3">
                            <p class="text-sm leading-6 text-teal-50">Naitwa Alex. Na wewe?</p>
                            <p class="mt-1 text-xs text-teal-100/60">My name is Alex. And you?</p>
                        </div>
                        <div class="max-w-[88%] rounded-2xl rounded-tl-md border border-slate-800 bg-slate-900 px-4 py-3">
                            <p class="text-sm leading-6 text-slate-200">Naitwa Amina. Karibu!</p>
                            <p class="mt-1 text-xs text-slate-500">My name is Amina. Welcome!</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 rounded-xl border border-slate-800 bg-slate-900/70 px-3 py-3 text-xs text-slate-500">
                        <span class="min-w-0 flex-1 truncate">Your turn to say hello…</span>
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-teal-300 text-slate-950" aria-hidden="true">↑</span>
                    </div>
                    <p class="mt-3 text-center text-[11px] leading-5 text-slate-500">A friendly example of the kind of phrases you can practise.</p>
                </div>
                <div class="mt-4 grid grid-cols-3 gap-2 sm:gap-3">
                    <div class="rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-3 text-center">
                        <p class="text-lg font-black text-teal-200">{{ count(config('kiswahili_personas')) }}</p>
                        <p class="mt-0.5 text-[10px] font-medium text-slate-400 sm:text-xs">AI characters</p>
                    </div>
                    <div class="rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-3 text-center">
                        <p class="text-lg font-black text-cyan-200">1:1</p>
                        <p class="mt-0.5 text-[10px] font-medium text-slate-400 sm:text-xs">Private practice</p>
                    </div>
                    <div class="rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-3 text-center">
                        <p class="text-lg font-black text-blue-200">Anytime</p>
                        <p class="mt-0.5 text-[10px] font-medium text-slate-400 sm:text-xs">Your pace</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section aria-labelledby="why-chatearn" class="py-14 sm:py-16">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-teal-300">Practice that feels practical</p>
            <h2 id="why-chatearn" class="mt-3 text-2xl font-black tracking-tight text-white sm:text-3xl">Build confidence for the conversations ahead.</h2>
            <p class="mt-3 text-sm leading-6 text-slate-400 sm:text-base">Start with useful phrases, then try them out in a low-pressure chat.</p>
        </div>
        <div class="mt-8 grid gap-4 sm:grid-cols-3">
            <article class="rounded-2xl border border-slate-800 bg-slate-900/50 p-5 sm:p-6">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-teal-300/10 text-xl text-teal-200" aria-hidden="true">🗣️</span>
                <h3 class="mt-4 font-bold text-white">Practise everyday Kiswahili</h3>
                <p class="mt-2 text-sm leading-6 text-slate-400">Try greetings, directions, and helpful phrases you can use while travelling.</p>
            </article>
            <article class="rounded-2xl border border-slate-800 bg-slate-900/50 p-5 sm:p-6">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-blue-300/10 text-xl text-blue-200" aria-hidden="true">🤝</span>
                <h3 class="mt-4 font-bold text-white">Chat without the pressure</h3>
                <p class="mt-2 text-sm leading-6 text-slate-400">Explore fictional AI characters and take your time finding the right words.</p>
            </article>
            <article class="rounded-2xl border border-slate-800 bg-slate-900/50 p-5 sm:p-6">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-indigo-300/10 text-xl text-indigo-200" aria-hidden="true">📌</span>
                <h3 class="mt-4 font-bold text-white">Pick up where you left off</h3>
                <p class="mt-2 text-sm leading-6 text-slate-400">Your conversations are saved to your account, ready whenever you want to practise again.</p>
            </article>
        </div>
    </section>

    <section aria-labelledby="getting-started" class="rounded-[1.75rem] border border-slate-800 bg-gradient-to-br from-[#101d2d] to-[#0a1020] p-5 sm:p-8 lg:p-10">
        <div class="grid gap-8 lg:grid-cols-[0.85fr_1.15fr] lg:items-center">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-cyan-300">Simple to get started</p>
                <h2 id="getting-started" class="mt-3 text-2xl font-black tracking-tight text-white sm:text-3xl">A few words today. More confidence tomorrow.</h2>
                <p class="mt-3 text-sm leading-6 text-slate-400">Create your account, explore the practice options, and choose what works for you.</p>
                <a href="{{ route('register') }}" class="mt-6 inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-white px-5 py-2.5 font-bold text-slate-950 transition hover:bg-teal-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                    Create your free account <span aria-hidden="true">→</span>
                </a>
            </div>
            <ol class="grid gap-3 sm:grid-cols-3">
                <li class="rounded-2xl border border-slate-700/70 bg-slate-950/40 p-4">
                    <span class="text-xs font-bold text-teal-200">01</span>
                    <h3 class="mt-2 text-sm font-bold text-white">Sign up</h3>
                    <p class="mt-1 text-xs leading-5 text-slate-400">Make your account in a moment.</p>
                </li>
                <li class="rounded-2xl border border-slate-700/70 bg-slate-950/40 p-4">
                    <span class="text-xs font-bold text-cyan-200">02</span>
                    <h3 class="mt-2 text-sm font-bold text-white">Explore</h3>
                    <p class="mt-1 text-xs leading-5 text-slate-400">Browse the tutor and AI characters.</p>
                </li>
                <li class="rounded-2xl border border-slate-700/70 bg-slate-950/40 p-4">
                    <span class="text-xs font-bold text-blue-200">03</span>
                    <h3 class="mt-2 text-sm font-bold text-white">Start chatting</h3>
                    <p class="mt-1 text-xs leading-5 text-slate-400">Activate once to unlock every AI chat.</p>
                </li>
            </ol>
        </div>
        <p class="mt-6 border-t border-slate-800 pt-4 text-xs leading-5 text-slate-500">
            AI chat activation is a one-time KSh {{ $activationPrice }} payment. The tutor and chat partners are AI-powered practice tools, not human language instructors.
        </p>
    </section>
    <div class="h-8 sm:h-12"></div>
@else
    @php $me = auth()->user(); @endphp
    <div class="mb-6">
        <p class="text-sm font-semibold text-blue-300">Your learning space</p>
        <h1 class="mt-1 text-3xl font-black tracking-tight text-white">Welcome, {{ $me->name }}</h1>
        <p class="mt-1 text-slate-400">Choose an AI chat partner to practise Kiswahili. Activate your account once for KSh {{ number_format(config('chatearn.chat_unlock_amount_kobo') / 100, 2) }} to unlock every chat.</p>
    </div>
    <section class="mb-5 flex flex-col gap-4 rounded-2xl border border-blue-400/20 bg-gradient-to-r from-[#111c34] to-[#0d1424] p-5 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-start gap-3">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-blue-500/15 text-lg text-blue-300" aria-hidden="true">🤖</span>
            <div>
                <h2 class="font-bold text-white">Your AI chat sessions</h2>
                <p class="mt-1 text-sm text-slate-400">Browse fictional characters, unlock any you like, and return to your chats whenever you want.</p>
            </div>
        </div>
        <a href="{{ route('inbox') }}" class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-300">Browse AI chats <span aria-hidden="true">→</span></a>
    </section>
    <div class="grid gap-4 sm:grid-cols-2">
        <a href="{{ route('inbox') }}" class="rounded-2xl border border-slate-800 bg-[#0b1120] p-5 transition hover:border-blue-500/40 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-300">
            <span class="text-lg" aria-hidden="true">💬</span>
            <h2 class="mt-2 font-bold text-white">AI practice chats</h2>
            <p class="mt-1 text-sm text-slate-400">{{ count(config('kiswahili_personas')) }} fictional characters · one-time account activation</p>
        </a>
        <a href="{{ route('tutor') }}" class="rounded-2xl border border-slate-800 bg-[#0b1120] p-5 transition hover:border-violet-500/40 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-300">
            <span class="text-lg" aria-hidden="true">✦</span>
            <h2 class="mt-2 font-bold text-white">AI Kiswahili tutor</h2>
            <p class="mt-1 text-sm text-slate-400">Practise greetings, directions, and useful phrases.</p>
        </a>
    </div>
@endguest
@endsection
