<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#070b16">
    <meta name="description" content="Practise useful Kiswahili for your Kenya journey with a friendly AI tutor and fictional chat partners. Learn at your own pace with chattconect.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="chattconect | Speak Kiswahili with confidence">
    <meta property="og:description" content="Practise useful Kiswahili for your Kenya journey with a friendly AI tutor and fictional chat partners.">
    <link rel="icon" type="image/svg+xml" href="{{ asset('chatearn-logo.svg') }}">
    <title>@yield('title', 'chattconect | Kiswahili chat practice')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#070b16] text-slate-100 antialiased">
@guest
    <nav class="sticky top-0 z-30 border-b border-slate-800/80 bg-[#070b16]/95 text-slate-300 shadow-lg shadow-black/10 backdrop-blur-xl">
        <div class="mx-auto flex max-w-6xl items-center gap-2 px-3 py-3 sm:gap-4 sm:px-4">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2 text-lg font-black tracking-tight text-white sm:text-xl">
                <img src="{{ asset('chatearn-logo.svg') }}" alt="" aria-hidden="true" class="h-8 w-8 sm:h-9 sm:w-9">
                chattconect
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
    <div id="app-shell" class="mx-auto grid min-h-screen max-w-[1500px] gap-0 px-0 lg:grid-cols-[250px_minmax(0,1fr)] lg:gap-5 lg:px-5 lg:py-5">
        <button type="button" class="fixed inset-0 z-40 hidden bg-black/60 backdrop-blur-sm lg:hidden" aria-label="Close menu" data-sidebar-overlay></button>
        <aside id="sidebar-panel" class="fixed inset-y-0 left-0 z-50 flex w-[250px] -translate-x-full flex-col overflow-hidden border-r border-[#1b2a44] bg-[#111d35] shadow-2xl shadow-black/30 transition-transform duration-200 lg:sticky lg:top-5 lg:z-auto lg:h-[calc(100vh-2.5rem)] lg:translate-x-0 lg:border lg:border-[#1b2a44] lg:rounded-[14px]">
            <div class="flex h-[66px] items-center border-b border-[#1b2a44] px-4">
                <button type="button" class="mr-2 grid h-9 w-9 place-items-center rounded-lg text-slate-400 transition hover:bg-white/[0.05] hover:text-white" aria-controls="sidebar-navigation" aria-expanded="false" data-sidebar-toggle aria-label="Toggle menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('chatearn-logo.svg') }}" alt="" aria-hidden="true" class="h-8 w-8 shrink-0">
                    <span class="text-[15px] font-bold text-[#e8edf7]">chattconect</span>
                </a>
            </div>

            <div class="mx-2.5 mt-2.5 rounded-xl border border-emerald-300/20 bg-[#111d35] px-3 py-2.5">
                <div class="text-[10px] font-semibold uppercase tracking-[0.07em] text-emerald-300">Available earnings</div>
                <div class="mt-0.5 font-bold text-emerald-200" style="font-size:20px">KSh {{ number_format((int) auth()->user()->earnings_kobo / 100, 2) }}</div>
                <div class="mt-0.5 text-[11px] text-slate-400">Wallet balance</div>
            </div>

            <nav id="sidebar-navigation" aria-label="Main navigation" class="flex-1 overflow-y-auto px-2.5 pb-3">
                <p class="px-3 pb-1 pt-2 text-[10px] uppercase tracking-[0.08em] text-[#4d6a99]">Menu</p>
                <a href="{{ route('inbox') }}" @class([
                    'mb-0.5 flex h-11 items-center gap-2.5 rounded-[10px] px-3 text-[14px] transition',
                    'border border-blue-400/25 bg-blue-400/[0.12] text-[#6399ff]' => request()->routeIs('inbox', 'ai-practice.*'),
                    'text-[#8fa3c8] hover:bg-[#0f1f3d] hover:text-[#e8edf7]' => ! request()->routeIs('inbox', 'ai-practice.*'),
                ])>
                    <span class="w-5 text-center">💬</span>
                    <span class="flex-1 font-medium">Chat Sessions</span>
                    <span class="rounded-full bg-blue-500 px-1.5 text-[9px] font-bold text-white">12</span>
                </a>
                <a href="{{ route('withdrawals.index') }}" @class([
                    'mb-0.5 flex h-11 items-center gap-2.5 rounded-[10px] px-3 text-[14px] transition',
                    'border border-blue-400/25 bg-blue-400/[0.12] text-[#6399ff]' => request()->routeIs('withdrawals.index'),
                    'text-[#8fa3c8] hover:bg-[#0f1f3d] hover:text-[#e8edf7]' => ! request()->routeIs('withdrawals.index'),
                ])>
                    <span class="w-5 text-center">💰</span><span class="font-medium">My Earnings</span>
                </a>
                <a href="{{ route('profile') }}" @class([
                    'mb-0.5 flex h-11 items-center gap-2.5 rounded-[10px] px-3 text-[14px] transition',
                    'border border-blue-400/25 bg-blue-400/[0.12] text-[#6399ff]' => request()->routeIs('profile*'),
                    'text-[#8fa3c8] hover:bg-[#0f1f3d] hover:text-[#e8edf7]' => ! request()->routeIs('profile*'),
                ])>
                    <span class="w-5 text-center">👤</span><span class="font-medium">Profile</span>
                </a>
                <p class="px-3 pb-1 pt-4 text-[10px] uppercase tracking-[0.08em] text-[#4d6a99]">Explore</p>
                <a href="{{ route('site-products') }}" @class([
                    'mb-0.5 flex h-11 items-center gap-2.5 rounded-[10px] px-3 text-[14px] transition',
                    'border border-blue-400/25 bg-blue-400/[0.12] text-[#6399ff]' => request()->routeIs('site-products'),
                    'text-[#8fa3c8] hover:bg-[#0f1f3d] hover:text-[#e8edf7]' => ! request()->routeIs('site-products'),
                ])>
                    <span class="w-5 text-center">🛍️</span><span class="font-medium">Site Products</span>
                </a>
                <a href="{{ route('surveys') }}" @class([
                    'mb-0.5 flex h-11 items-center gap-2.5 rounded-[10px] px-3 text-[14px] transition',
                    'border border-blue-400/25 bg-blue-400/[0.12] text-[#6399ff]' => request()->routeIs('surveys'),
                    'text-[#8fa3c8] hover:bg-[#0f1f3d] hover:text-[#e8edf7]' => ! request()->routeIs('surveys'),
                ])>
                    <span class="w-5 text-center">📋</span><span class="font-medium">Surveys</span>
                </a>
                <a href="{{ route('ai-training') }}" @class([
                    'mb-0.5 flex h-11 items-center gap-2.5 rounded-[10px] px-3 text-[14px] transition',
                    'border border-blue-400/25 bg-blue-400/[0.12] text-[#6399ff]' => request()->routeIs('ai-training'),
                    'text-[#8fa3c8] hover:bg-[#0f1f3d] hover:text-[#e8edf7]' => ! request()->routeIs('ai-training'),
                ])>
                    <span class="w-5 text-center">🤖</span><span class="font-medium">AI Training</span>
                </a>
                <div class="mb-0.5 flex h-11 items-center gap-2.5 rounded-[10px] px-3 text-[14px] text-[#8fa3c8]">
                    <span class="w-5 text-center">🎁</span><span class="font-medium">Refer &amp; Earn</span>
                </div>
                <button type="button" class="mb-0.5 flex h-11 w-full items-center gap-2.5 rounded-[10px] px-3 text-[14px] text-[#8fa3c8] transition hover:bg-[#0f1f3d] hover:text-[#e8edf7]" aria-expanded="false" aria-controls="withdrawals-dropdown" data-withdrawals-toggle>
                    <span class="w-5 text-center">💸</span>
                    <span class="flex-1 text-left font-medium">Withdrawals</span>
                    <svg class="h-4 w-4 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                    </svg>
                </button>
                <div id="withdrawals-dropdown" class="grid grid-rows-[0fr] transition-[grid-template-rows] duration-200">
                    <div class="overflow-hidden">
                        <a href="{{ route('withdrawals.index') }}" class="flex h-10 items-center pl-[44px] pr-3 text-[13px] text-[#aab2c5] transition hover:text-white">Withdraw now</a>
                        <div class="flex h-10 items-center pl-[44px] pr-3 text-[13px] text-[#aab2c5]">Withdrawal history</div>
                    </div>
                </div>
                @if(auth()->user()->is_admin)
                    <p class="px-3 pb-1 pt-4 text-[10px] uppercase tracking-[0.08em] text-[#4d6a99]">Account</p>
                    <a href="{{ route('admin.withdrawals.index') }}" class="flex h-11 items-center gap-2.5 rounded-[10px] px-3 text-[14px] text-[#8fa3c8] transition hover:bg-[#0f1f3d] hover:text-[#e8edf7]">Withdrawal review</a>
                    <a href="{{ route('super-admin.dashboard') }}" class="flex h-11 items-center gap-2.5 rounded-[10px] px-3 text-[14px] text-[#8fa3c8] transition hover:bg-[#0f1f3d] hover:text-[#e8edf7]">Super admin</a>
                @endif

                <p class="px-3 pb-1 pt-4 text-[10px] uppercase tracking-[0.08em] text-[#4d6a99]">Account</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex h-11 w-full items-center gap-2.5 rounded-[10px] px-3 text-[14px] text-[#8fa3c8] transition hover:bg-[#0f1f3d] hover:text-[#e8edf7]">
                        <span class="w-5 text-center">🚪</span><span class="font-medium">Sign Out</span>
                    </button>
                </form>
            </nav>

            <div class="flex items-center gap-2.5 border-t border-[#1b2a44] px-3.5 py-3">
                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-gradient-to-br from-[#3b7fff] to-[#7b5ea7] text-xs font-bold text-white">
                    {{ mb_strtoupper(mb_substr(auth()->user()->name ?? 'U', 0, 2)) }}
                </span>
                <div class="min-w-0">
                    <p class="truncate text-[13px] font-medium text-slate-200">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-emerald-400">● Active</p>
                </div>
            </div>
        </aside>

        <main class="min-w-0 px-3 pb-20 pt-0 sm:px-4 lg:px-0 lg:pb-8 lg:pt-1">
            <div class="mb-3 flex h-[58px] items-center justify-between border-b border-slate-800/80 px-4 lg:hidden">
                <div class="flex items-center gap-2">
                    <button type="button" class="grid h-9 w-9 place-items-center rounded-lg text-slate-400" aria-controls="sidebar-navigation" aria-expanded="false" data-mobile-sidebar-toggle aria-label="Open menu">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <img src="{{ asset('chatearn-logo.svg') }}" alt="" aria-hidden="true" class="h-7 w-7">
                    <span class="text-sm font-bold text-white">chattconect</span>
                </div>
                <div class="text-right">
                    <p class="text-xs font-bold text-emerald-300">KSh {{ number_format((int) auth()->user()->earnings_kobo / 100, 2) }}</p>
                    <p class="text-[10px] text-slate-500">Available earnings</p>
                </div>
            </div>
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
    <nav class="fixed inset-x-0 bottom-0 z-30 grid h-[58px] grid-cols-5 border-t border-slate-800 bg-[#111d35] px-1 pb-[env(safe-area-inset-bottom)] lg:hidden" aria-label="Mobile navigation">
        <a href="{{ route('inbox') }}" @class(['flex flex-col items-center justify-center gap-1 text-[10px]', 'text-[#6399ff]' => request()->routeIs('inbox', 'ai-practice.*'), 'text-slate-500' => ! request()->routeIs('inbox', 'ai-practice.*')])>
            <span class="text-lg">💬</span><span>Chats</span>
        </a>
        <a href="{{ route('withdrawals.index') }}" @class(['flex flex-col items-center justify-center gap-1 text-[10px]', 'text-[#6399ff]' => request()->routeIs('withdrawals.index'), 'text-slate-500' => ! request()->routeIs('withdrawals.index')])>
            <span class="text-lg">💰</span><span>Earnings</span>
        </a>
        <a href="{{ route('profile') }}" @class(['flex flex-col items-center justify-center gap-1 text-[10px]', 'text-[#6399ff]' => request()->routeIs('profile*'), 'text-slate-500' => ! request()->routeIs('profile*')])>
            <span class="text-lg">👤</span><span>Profile</span>
        </a>
        <a href="{{ route('withdrawals.index') }}" class="flex flex-col items-center justify-center gap-1 text-[10px] text-slate-500">
            <span class="text-lg">🎁</span><span>Refer</span>
        </a>
        <a href="{{ route('withdrawals.index') }}" class="flex flex-col items-center justify-center gap-1 text-[10px] text-slate-500">
            <span class="text-lg">💸</span><span>Withdraw</span>
        </a>
    </nav>
@endauth
@stack('scripts')
</body>
</html>
