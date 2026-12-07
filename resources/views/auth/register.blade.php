@extends('layouts.app')
@section('content')
<form method="POST" action="{{ url('/register') }}" class="mx-auto mt-2 max-w-xl overflow-hidden rounded-2xl border border-slate-800 bg-[#0b1120] shadow-2xl shadow-black/20">
    @csrf
    <div class="border-b border-slate-800 bg-gradient-to-r from-[#101a31] to-[#0d1424] px-6 py-6 text-white sm:px-8">
        <p class="text-sm font-semibold uppercase tracking-[0.16em] text-blue-300">Karibu · welcome</p>
        <h1 class="mt-1 text-3xl font-black">Create your account</h1>
        <p class="mt-1 text-sm text-slate-400">Unlock fictional AI chat partners and practise Kiswahili at your own pace.</p>
    </div>
    <div class="p-6 sm:p-8">
    <label class="mb-1 block text-sm font-bold text-slate-200">Name</label>
    <input name="name" value="{{ old('name') }}" required class="mb-4 w-full rounded-xl border border-slate-700 bg-[#080d19] px-3 py-3 text-slate-100 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
    <label class="mb-1 block text-sm font-bold text-slate-200">Email</label>
    <input type="email" name="email" value="{{ old('email') }}" required class="mb-4 w-full rounded-xl border border-slate-700 bg-[#080d19] px-3 py-3 text-slate-100 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
    <label class="mb-1 block text-sm font-bold text-slate-200">Password (8+ characters)</label>
    <input type="password" name="password" required minlength="8" class="mb-4 w-full rounded-xl border border-slate-700 bg-[#080d19] px-3 py-3 text-slate-100 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">

    <label class="mb-4 flex items-start gap-2 text-sm text-slate-400">
        <input type="checkbox" name="adult" value="1" required class="mt-1 accent-blue-500" @checked(old('adult'))>
        <span>I am 18 or older and I will not share my password or send money outside this site.</span>
    </label>

    <button class="rounded-xl bg-blue-600 px-6 py-3 font-bold text-white shadow-lg shadow-blue-900/30 transition hover:bg-blue-500">Create account</button>
    <a href="{{ route('login') }}" class="ml-3 text-sm font-semibold text-blue-300 hover:text-blue-200 hover:underline">I already have an account</a>
    </div>
</form>
@endsection
