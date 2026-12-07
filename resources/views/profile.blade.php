@extends('layouts.app')
@section('content')
@php $u = auth()->user(); @endphp
<div class="mx-auto grid max-w-3xl gap-5">
    <form method="POST" action="{{ route('profile.update') }}" class="rounded-2xl border border-slate-800 bg-[#0b1120] p-6">
        @csrf
        <h1 class="mb-4 text-2xl font-extrabold text-white">Account Details</h1>
        <p class="mb-4 text-sm text-slate-400">Email: {{ $u->email }}</p>
        <label class="mb-1 block text-sm font-semibold text-slate-200">Name</label>
        <input name="name" value="{{ old('name', $u->name) }}" required class="mb-3 w-full rounded-xl border border-slate-700 bg-[#080d19] px-3 py-3 text-slate-100 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">

        <button class="rounded-xl bg-blue-600 px-5 py-3 font-bold text-white transition hover:bg-blue-500">Save profile</button>
    </form>

    <form id="change-password" method="POST" action="{{ route('profile.password') }}" class="rounded-2xl border border-slate-800 bg-[#0b1120] p-6">
        @csrf
        <h2 class="mb-4 text-xl font-extrabold text-white">Change Password</h2>
        <label for="current_password" class="mb-1 block text-sm font-semibold text-slate-200">Current password</label>
        <input id="current_password" type="password" name="current_password" autocomplete="current-password" required class="mb-3 w-full rounded-xl border border-slate-700 bg-[#080d19] px-3 py-3 text-slate-100 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        <label for="password" class="mb-1 block text-sm font-semibold text-slate-200">New password</label>
        <input id="password" type="password" name="password" minlength="8" autocomplete="new-password" required class="mb-3 w-full rounded-xl border border-slate-700 bg-[#080d19] px-3 py-3 text-slate-100 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        <label for="password_confirmation" class="mb-1 block text-sm font-semibold text-slate-200">Confirm new password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required class="mb-4 w-full rounded-xl border border-slate-700 bg-[#080d19] px-3 py-3 text-slate-100 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        <button class="rounded-xl bg-blue-600 px-5 py-3 font-bold text-white transition hover:bg-blue-500">Change password</button>
    </form>
</div>
@endsection
