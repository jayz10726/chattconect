@extends('layouts.app')
@section('title', 'chattconect | Teach Kiswahili to Foreigners & Earn')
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
                    Turn your native Kiswahili into real income
                </span>
                <h1 class="mt-6 text-4xl font-black leading-[1.08] tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Teach Kiswahili.<br>
                    <span class="bg-gradient-to-r from-teal-200 via-cyan-300 to-blue-400 bg-clip-text text-transparent">Get Paid to Chat.</span>
                </h1>
                <p class="mt-5 max-w-xl text-base leading-7 text-slate-300 sm:text-lg sm:leading-8">
                    Foreigners visiting and moving to East Africa want to learn real, everyday Kiswahili from native speakers. Help learners practice through 1-on-1 chats and earn for every session you complete.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a href="{{ route('register') }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-teal-300 px-6 py-3 font-bold text-slate-950 shadow-lg shadow-teal-950/30 transition hover:-translate-y-0.5 hover:bg-teal-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-200">
                        Start Teaching & Earning <span aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex min-h-12 items-center justify-center rounded-xl border border-slate-700 bg-slate-950/40 px-6 py-3 font-semibold text-slate-100 transition hover:border-slate-500 hover:bg-slate-800/70 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-300">
                        Tutor Sign In
                    </a>
                </div>
                <p class="mt-4 text-xs leading-5 text-slate-400">
                    Free to register. One-time KSh {{ $activationPrice }} tutor activation unlocks access to active student chats.
                </p>
                <div class="mt-7 flex flex-wrap gap-2 text-xs font-medium text-slate-300">
                    <span class="rounded-full border border-slate-700/80 bg-slate-900/70 px-3 py-1.5">🇰🇪 For native Kiswahili speakers</span>
                    <span class="rounded-full border border-slate-700/80 bg-slate-900/70 px-3 py-1.5">🌍 Connect with global learners</span>
                    <span class="rounded-full border border-slate-700/80 bg-slate-900/70 px-3 py-1.5">💸 Earn on your schedule</span>
                </div>
            </div>

            <div class="mx-auto w-full max-w-md lg:max-w-none">
                <div class="relative rounded-[1.75rem] border border-white/10 bg-slate-950/75 p-4 shadow-2xl shadow-black/30 sm:p-5">
                    <div class="absolute -inset-3 -z-10 rounded-[2rem] bg-gradient-to-br from-teal-400/20 via-blue-500/10 to-indigo-500/20 blur-2xl"></div>
                    <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                        <div class="flex items-center gap-3">
                            <span class="grid h-11 w-11 place-items-center rounded-2xl bg-gradient-to-br from-teal-300 to-cyan-500 text-xl shadow-lg shadow-teal-950/40" aria-hidden="true">🌍</span>
                            <div>
                                <p class="font-bold text-white">Sarah (UK Traveller)</p>
                                <p class="mt-0.5 text-xs text-slate-400">Learning everyday greetings & travel phrases</p>
                            </div>
                        </div>
                        <span class="rounded-full border border-emerald-300/20 bg-emerald-300/10 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wide text-emerald-300">Paid Session</span>
                    </div>
                    <div class="space-y-4 py-5">
                        <div class="max-w-[88%] rounded-2xl rounded-tl-md border border-slate-800 bg-slate-900 px-4 py-3">
                            <p class="text-[11px] font-semibold text-cyan-300">Student</p>
                            <p class="mt-0.5 text-sm leading-6 text-slate-200">Hi! How do I politely ask for the bill at a restaurant in Nairobi?</p>
                        </div>
                        <div class="ml-auto max-w-[88%] rounded-2xl rounded-tr-md border border-teal-300/20 bg-teal-300/[0.12] px-4 py-3">
                            <p class="text-[11px] font-semibold text-teal-200">You (Tutor)</p>
                            <p class="mt-0.5 text-sm leading-6 text-teal-50">You can say: “Naomba bili, tafadhali.” It means “May I have the bill, please.”</p>
                        </div>
                        <div class="max-w-[88%] rounded-2xl rounded-tl-md border border-slate-800 bg-slate-900 px-4 py-3">
                            <p class="text-[11px] font-semibold text-cyan-300">Student</p>
                            <p class="mt-0.5 text-sm leading-6 text-slate-200">Asante sana! That is super helpful.</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between rounded-xl border border-slate-800 bg-slate-900/70 px-3.5 py-3 text-xs">
                        <span class="text-slate-400">Reply to keep teaching & earning…</span>
                        <span class="rounded-md bg-emerald-400/15 px-2 py-1 font-semibold text-emerald-300">+ Earning Active</span>
                    </div>
                    <p class="mt-3 text-center text-[11px] leading-5 text-slate-500">Help real tourists, expats, and language learners master practical Kiswahili.</p>
                </div>
                <div class="mt-4 grid grid-cols-3 gap-2 sm:gap-3">
                    <div class="rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-3 text-center">
                        <p class="text-lg font-black text-teal-200">{{ count(config('kiswahili_personas')) }}+</p>
                        <p class="mt-0.5 text-[10px] font-medium text-slate-400 sm:text-xs">Active learners</p>
                    </div>
                    <div class="rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-3 text-center">
                        <p class="text-lg font-black text-cyan-200">1:1</p>
                        <p class="mt-0.5 text-[10px] font-medium text-slate-400 sm:text-xs">Direct chat lessons</p>
                    </div>
                    <div class="rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-3 text-center">
                        <p class="text-lg font-black text-blue-200">24/7</p>
                        <p class="mt-0.5 text-[10px] font-medium text-slate-400 sm:text-xs">Flexible hours</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section aria-labelledby="why-chatearn" class="py-14 sm:py-16">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-teal-300">Why teach on chattconect</p>
            <h2 id="why-chatearn" class="mt-3 text-2xl font-black tracking-tight text-white sm:text-3xl">Your everyday Kiswahili is a valuable skill.</h2>
            <p class="mt-3 text-sm leading-6 text-slate-400 sm:text-base">No formal teaching degree needed—just fluency, patience, and clear explanations.</p>
        </div>
        <div class="mt-8 grid gap-4 sm:grid-cols-3">
            <article class="rounded-2xl border border-slate-800 bg-slate-900/50 p-5 sm:p-6">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-teal-300/10 text-xl text-teal-200" aria-hidden="true">💬</span>
                <h3 class="mt-4 font-bold text-white">Teach practical phrases</h3>
                <p class="mt-2 text-sm leading-6 text-slate-400">Guide foreigners through greetings, bargaining, directions, and Kenyan culture via text chat.</p>
            </article>
            <article class="rounded-2xl border border-slate-800 bg-slate-900/50 p-5 sm:p-6">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-blue-300/10 text-xl text-blue-200" aria-hidden="true">💰</span>
                <h3 class="mt-4 font-bold text-white">Earn from every student chat</h3>
                <p class="mt-2 text-sm leading-6 text-slate-400">Pick up open student requests, hold engaging practice conversations, and grow your tutor earnings.</p>
            </article>
            <article class="rounded-2xl border border-slate-800 bg-slate-900/50 p-5 sm:p-6">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-indigo-300/10 text-xl text-indigo-200" aria-hidden="true">📱</span>
                <h3 class="mt-4 font-bold text-white">Work from anywhere</h3>
                <p class="mt-2 text-sm leading-6 text-slate-400">Log in from your phone or laptop whenever you are free and reply at your own pace.</p>
            </article>
        </div>
    </section>

    <section aria-labelledby="getting-started" class="rounded-[1.75rem] border border-slate-800 bg-gradient-to-br from-[#101d2d] to-[#0a1020] p-5 sm:p-8 lg:p-10">
        <div class="grid gap-8 lg:grid-cols-[0.85fr_1.15fr] lg:items-center">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-cyan-300">How it works</p>
                <h2 id="getting-started" class="mt-3 text-2xl font-black tracking-tight text-white sm:text-3xl">Start teaching foreigners in three simple steps.</h2>
                <p class="mt-3 text-sm leading-6 text-slate-400">Set up your tutor profile, activate your account, and start chatting with international learners.</p>
                <a href="{{ route('register') }}" class="mt-6 inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-white px-5 py-2.5 font-bold text-slate-950 transition hover:bg-teal-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                    Create your tutor account <span aria-hidden="true">→</span>
                </a>
            </div>
            <ol class="grid gap-3 sm:grid-cols-3">
                <li class="rounded-2xl border border-slate-700/70 bg-slate-950/40 p-4">
                    <span class="text-xs font-bold text-teal-200">01</span>
                    <h3 class="mt-2 text-sm font-bold text-white">Register</h3>
                    <p class="mt-1 text-xs leading-5 text-slate-400">Create your free Kiswahili tutor account in seconds.</p>
                </li>
                <li class="rounded-2xl border border-slate-700/70 bg-slate-950/40 p-4">
                    <span class="text-xs font-bold text-cyan-200">02</span>
                    <h3 class="mt-2 text-sm font-bold text-white">Activate</h3>
                    <p class="mt-1 text-xs leading-5 text-slate-400">Complete your one-time KSh {{ $activationPrice }} tutor activation.</p>
                </li>
                <li class="rounded-2xl border border-slate-700/70 bg-slate-950/40 p-4">
                    <span class="text-xs font-bold text-blue-200">03</span>
                    <h3 class="mt-2 text-sm font-bold text-white">Teach & Earn</h3>
                    <p class="mt-1 text-xs leading-5 text-slate-400">Chat with foreigners learning Kiswahili and earn per session.</p>
                </li>
            </ol>
        </div>
        <p class="mt-6 border-t border-slate-800 pt-4 text-xs leading-5 text-slate-500">
            Tutor account activation requires a one-time KSh {{ $activationPrice }} fee to unlock student chat rooms and earning features.
        </p>
    </section>
    <div class="h-8 sm:h-12"></div>
@else
    @php $me = auth()->user(); @endphp
    <div class="mb-6">
        <p class="text-sm font-semibold text-teal-300">Tutor Workspace</p>
        <h1 class="mt-1 text-3xl font-black tracking-tight text-white">Karibu, {{ $me->name }}</h1>
        <p class="mt-1 text-slate-400">Connect with foreigners learning Kiswahili and earn from your lessons. Activate your tutor account once for KSh {{ number_format(config('chatearn.chat_unlock_amount_kobo') / 100, 2) }} to unlock all student chats.</p>
    </div>
    <section class="mb-5 flex flex-col gap-4 rounded-2xl border border-teal-400/20 bg-gradient-to-r from-[#111c34] to-[#0d1424] p-5 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-start gap-3">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-teal-500/15 text-lg text-teal-300" aria-hidden="true">🌍</span>
            <div>
                <h2 class="font-bold text-white">Student Lesson Inbox</h2>
                <p class="mt-1 text-sm text-slate-400">Browse international learners looking for Kiswahili practice, reply to messages, and track your active chats.</p>
            </div>
        </div>
        <a href="{{ route('inbox') }}" class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-lg bg-teal-400 px-4 py-2.5 text-sm font-bold text-slate-950 transition hover:bg-teal-300 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-200">Open Student Chats <span aria-hidden="true">→</span></a>
    </section>
    <div class="grid gap-4 sm:grid-cols-2">
        <a href="{{ route('inbox') }}" class="rounded-2xl border border-slate-800 bg-[#0b1120] p-5 transition hover:border-teal-500/40 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-300">
            <span class="text-lg" aria-hidden="true">💬</span>
            <h2 class="mt-2 font-bold text-white">Active Foreign Learners</h2>
            <p class="mt-1 text-sm text-slate-400">{{ count(config('kiswahili_personas')) }} students online · teach & earn per chat</p>
        </a>
        <a href="{{ route('tutor') }}" class="rounded-2xl border border-slate-800 bg-[#0b1120] p-5 transition hover:border-blue-500/40 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-300">
            <span class="text-lg" aria-hidden="true">📚</span>
            <h2 class="mt-2 font-bold text-white">Lesson Guides & Phrases</h2>
            <p class="mt-1 text-sm text-slate-400">Quick Kiswahili teaching prompts, common translations, and tutor tips.</p>
        </a>
    </div>
@endguest
@endsection