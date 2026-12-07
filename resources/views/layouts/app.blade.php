<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#070b16">
    <meta name="description" content="Practise useful Kiswahili for your Kenya journey with a friendly AI tutor and fictional chat partners. Learn at your own pace with ChatEarn.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="ChatEarn | Speak Kiswahili with confidence">
    <meta property="og:description" content="Practise useful Kiswahili for your Kenya journey with a friendly AI tutor and fictional chat partners.">
    <link rel="icon" type="image/svg+xml" href="{{ asset('chatearn-logo.svg') }}">
    <title>@yield('title', 'ChatEarn | Kiswahili chat practice')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#070b16] text-slate-100 antialiased">
@guest
    <nav class="sticky top-0 z-30 border-b border-slate-800/80 bg-[#070b16]/95 text-slate-300 shadow-lg shadow-black/10 backdrop-blur-xl">
        <div class="mx-auto flex max-w-6xl items-center gap-2 px-3 py-3 sm:gap-4 sm:px-4">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2 text-lg font-black tracking-tight text-white sm:text-xl">
                <img src="{{ asset('chatearn-logo.svg') }}" alt="" aria-hidden="true" class="h-8 w-8 sm:h-9 sm:w-9">
                ChatEarn
            </a>
            <div class="ml-auto flex shrink-0 items-center gap-1.5 sm:gap-3" aria-label="Account navigation">
                <a href="{{ route('home') }}" class="hidden rounded-lg px-3 py-2 text-sm font-medium transition hover:bg-white/5 hover:text-white sm:inline-flex">Explore</a>
                <a href="{{ route('login') }}" class="rounded-lg border border-slate-700 px-2.5 py-2 text-xs font-semibold text-slate-300 transition hover:border-slate-500 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-300 sm:px-4 sm:text-sm">Sign in</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-blue-600 px-3 py-2 text-xs font-bold text-white shadow-lg shadow-blue-900/30 transition hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-300 sm:px-4 sm:text-sm">Sign up <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-6xl px-4 pb-16 pt-6 sm:pt-9">
        @if(session('ok'))
            <div class="mb-4 rounded-xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-emerald-200">{{ session('ok') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-rose-200">
                @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
        @endif
        @yield('content')
    </main>
@endguest

@auth
    <div class="mx-auto grid min-h-screen max-w-[1500px] gap-4 px-3 py-4 sm:px-5 lg:grid-cols-[250px_minmax(0,1fr)] lg:gap-6 lg:px-6 lg:py-6">
        <aside class="flex flex-col rounded-2xl border border-slate-800 bg-gradient-to-b from-[#0d1526] to-[#090e19] p-4 shadow-xl shadow-black/10 lg:sticky lg:top-6 lg:h-[calc(100vh-3rem)] lg:overflow-y-auto">
            <a href="{{ route('home') }}" class="mb-5 flex items-center gap-3 border-b border-slate-800/80 px-1 pb-5">
                <img src="{{ asset('chatearn-logo.svg') }}" alt="" aria-hidden="true" class="h-10 w-10 shrink-0">
                <span>
                    <span class="block text-lg font-black tracking-tight text-white">ChatEarn</span>
                    <span class="block text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-500">Your space</span>
                </span>
            </a>

            <nav aria-label="Main navigation" class="space-y-2">
                <a href="{{ route('inbox') }}" @class([
                    'group flex items-center gap-3 rounded-2xl border p-3 transition',
                    'border-cyan-300/25 bg-gradient-to-br from-cyan-400/15 via-blue-500/10 to-indigo-500/10 shadow-lg shadow-cyan-950/20' => request()->routeIs('inbox', 'ai-practice.*'),
                    'border-slate-800 bg-slate-900/40 hover:border-slate-700 hover:bg-slate-800/60' => ! request()->routeIs('inbox', 'ai-practice.*'),
                ])>
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-cyan-300/10 text-lg text-cyan-200 ring-1 ring-cyan-200/10">💬</span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-sm font-bold text-white">Chat Sessions</span>
                        <span class="mt-0.5 block text-[11px] text-slate-400">Your conversations</span>
                    </span>
                    <span class="text-slate-500 transition group-hover:translate-x-0.5 group-hover:text-cyan-200" aria-hidden="true">→</span>
                </a>

                <p class="px-2 pb-0.5 pt-4 text-[10px] font-bold uppercase tracking-[0.16em] text-slate-500">Account</p>
                <div @class([
                    'rounded-2xl border p-1 transition',
                    'border-amber-300/25 bg-amber-400/10' => request()->routeIs('profile*'),
                    'border-slate-800 bg-slate-900/40 hover:border-slate-700 hover:bg-slate-800/60' => ! request()->routeIs('profile*'),
                ])>
                    <a href="{{ route('profile') }}" @class([
                        'flex items-center gap-3 rounded-xl p-2.5',
                        'text-amber-100' => request()->routeIs('profile*'),
                        'text-slate-300' => ! request()->routeIs('profile*'),
                    ])>
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-amber-300/10 text-lg">👤</span>
                        <span>
                            <span class="block text-sm font-bold">Profile</span>
                            <span class="mt-0.5 block text-[11px] text-slate-500">Your account details</span>
                        </span>
                    </a>
                </div>

                <p class="px-2 pb-0.5 pt-4 text-[10px] font-bold uppercase tracking-[0.16em] text-slate-500">Earn &amp; withdraw</p>
                <div class="rounded-2xl border border-emerald-300/15 bg-gradient-to-br from-emerald-400/[0.08] to-slate-900/70 p-3">
                    <div class="flex items-center gap-2.5">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-emerald-300/10 text-lg">💰</span>
                        <span class="min-w-0 flex-1 text-sm font-bold text-slate-200">My Earnings</span>
                        <span class="rounded-full border border-slate-700 bg-slate-950/50 px-2 py-1 text-[9px] font-bold uppercase tracking-wide text-slate-400">Soon</span>
                    </div>
                    <p class="mt-2 text-[11px] leading-5 text-slate-400">Planned: KSh 2 per completed chat with a real user.</p>
                    <p class="mt-1 text-[10px] leading-4 text-amber-200/80">Not active. Simulated chats earn nothing.</p>
                </div>
                <div class="rounded-2xl border border-fuchsia-300/15 bg-gradient-to-br from-fuchsia-400/[0.08] to-slate-900/70 p-3">
                    <div class="flex items-center gap-2.5">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-fuchsia-300/10 text-lg">🎁</span>
                        <span class="min-w-0 flex-1 text-sm font-bold text-slate-200">Refer &amp; Earn</span>
                        <span class="rounded-full border border-slate-700 bg-slate-950/50 px-2 py-1 text-[9px] font-bold uppercase tracking-wide text-slate-400">Soon</span>
                    </div>
                    <p class="mt-2 text-[11px] leading-5 text-slate-400">Referral rewards are not active.</p>
                </div>
                <div class="rounded-2xl border border-blue-300/15 bg-gradient-to-br from-blue-400/[0.08] to-slate-900/70 p-3">
                    <div class="flex items-center gap-2.5">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-blue-300/10 text-lg">💸</span>
                        <span class="min-w-0 flex-1 text-sm font-bold text-slate-200">Withdraw</span>
                        <span class="rounded-full border border-slate-700 bg-slate-950/50 px-2 py-1 text-[9px] font-bold uppercase tracking-wide text-slate-400">Soon</span>
                    </div>
                    <p class="mt-2 text-[11px] leading-5 text-slate-400">Requires account activation and KSh 1,000 balance.</p>
                    <p class="mt-1 text-[10px] leading-4 text-slate-500">Payout method is not configured.</p>
                </div>
            </nav>
        </aside>

        <main class="min-w-0 pb-8 pt-1">
            @if(session('ok'))
                <div class="mb-4 rounded-xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-emerald-200">{{ session('ok') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-4 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-rose-200">
                    @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
                </div>
            @endif
            @yield('content')
        </main>
    </div>
@endauth
@stack('scripts')
</body>
</html>
