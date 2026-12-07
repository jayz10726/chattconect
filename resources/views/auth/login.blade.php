@extends('layouts.app')
@section('content')
<form method="POST" action="{{ url('/login') }}" class="mx-auto mt-2 max-w-md overflow-hidden rounded-2xl border border-slate-800 bg-[#0b1120] shadow-2xl shadow-black/20">
    @csrf
    <div class="border-b border-slate-800 bg-gradient-to-r from-[#101a31] to-[#0d1424] px-6 py-6 text-white">
        <p class="text-sm font-semibold uppercase tracking-[0.16em] text-blue-300">Karibu tena · welcome back</p>
        <h1 class="mt-1 text-3xl font-black">Log in</h1>
    </div>
    <div class="p-6">
        <label class="mb-1 block text-sm font-bold text-slate-200">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required class="mb-4 w-full rounded-xl border border-slate-700 bg-[#080d19] px-3 py-3 text-slate-100 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        <label class="mb-1 block text-sm font-bold text-slate-200">Password</label>
        <input type="password" name="password" required class="mb-4 w-full rounded-xl border border-slate-700 bg-[#080d19] px-3 py-3 text-slate-100 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        <label class="mb-5 flex items-center gap-2 text-sm text-slate-400"><input type="checkbox" name="remember" value="1" class="rounded border-slate-600 bg-slate-900 text-blue-500 focus:ring-blue-500"> Keep me logged in</label>
        <button class="rounded-xl bg-blue-600 px-6 py-3 font-bold text-white shadow-lg shadow-blue-900/30 transition hover:bg-blue-500">Log in</button>
        <a href="{{ route('register') }}" class="ml-3 text-sm font-semibold text-blue-300 hover:text-blue-200 hover:underline">Create an account</a>
    </div>
</form>
@endsection
