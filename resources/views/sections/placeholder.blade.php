@extends('layouts.app')
@section('content')
<section class="mx-auto max-w-3xl rounded-2xl border border-slate-800 bg-[#0b1120] p-6 sm:p-8">
    <span class="text-3xl" aria-hidden="true">{{ $icon }}</span>
    <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-white">{{ $title }}</h1>
    <p class="mt-3 text-sm leading-6 text-slate-400">{{ $description }}</p>
    <p class="mt-5 rounded-xl border border-blue-400/20 bg-blue-400/5 p-4 text-sm text-blue-100">This section is a preview and is not active yet.</p>
    <a href="{{ route('inbox') }}" class="mt-6 inline-flex rounded-lg bg-blue-600 px-4 py-2 text-sm font-bold text-white transition hover:bg-blue-500">Back to chats</a>
</section>
@endsection
