@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-5xl">
    <h1 class="text-3xl font-extrabold tracking-tight text-white">Withdrawal administration</h1>
    <p class="mt-2 text-sm leading-6 text-slate-400">Record approved earnings credits, then review and pay eligible M-Pesa requests manually.</p>

    <form method="POST" action="{{ route('admin.withdrawals.credit') }}" class="mt-6 grid gap-4 rounded-2xl border border-slate-800 bg-[#0b1120] p-5 sm:grid-cols-3">
        @csrf
        <h2 class="text-lg font-bold text-white sm:col-span-3">Add an approved earnings credit</h2>
        <label class="text-sm font-semibold text-slate-300">
            Account email
            <input type="email" name="email" value="{{ old('email') }}" required class="mt-1.5 block w-full rounded-xl border border-slate-700 bg-slate-950 px-3 py-2.5 text-white">
        </label>
        <label class="text-sm font-semibold text-slate-300">
            Amount (KSh)
            <input type="number" name="amount_ksh" min="1" step="1" value="{{ old('amount_ksh') }}" required class="mt-1.5 block w-full rounded-xl border border-slate-700 bg-slate-950 px-3 py-2.5 text-white">
        </label>
        <label class="text-sm font-semibold text-slate-300">
            Reason (audit record)
            <input type="text" name="reason" value="{{ old('reason') }}" maxlength="200" required class="mt-1.5 block w-full rounded-xl border border-slate-700 bg-slate-950 px-3 py-2.5 text-white">
        </label>
        <div class="sm:col-span-3">
            <button type="submit" class="rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-600">Credit earnings</button>
        </div>
    </form>

    <section class="mt-8">
        <h2 class="mb-3 text-lg font-bold text-white">Withdrawal requests</h2>
        <div class="space-y-3">
            @forelse($withdrawals as $withdrawal)
                <article class="rounded-2xl border border-slate-800 bg-[#0b1120] p-4 sm:p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="font-bold text-white">{{ $withdrawal->user->name }} <span class="font-normal text-slate-400">({{ $withdrawal->user->email }})</span></p>
                            <p class="mt-1 text-sm text-slate-300">KSh {{ number_format($withdrawal->amount_cents / 100, 2) }} · M-Pesa {{ $withdrawal->payout_details }}</p>
                            <p class="mt-1 text-xs text-slate-500">Submitted {{ $withdrawal->created_at->format('M j, Y H:i') }} · <span class="capitalize">{{ $withdrawal->status }}</span></p>
                        </div>
                        @if($withdrawal->status === 'pending')
                            <div class="flex gap-2">
                                <form method="POST" action="{{ route('admin.withdrawals.paid', $withdrawal) }}" onsubmit="return confirm('Confirm you have sent this M-Pesa payment?')">
                                    @csrf
                                    <button type="submit" class="rounded-lg bg-emerald-700 px-3 py-2 text-xs font-bold text-white hover:bg-emerald-600">Mark paid</button>
                                </form>
                                <form method="POST" action="{{ route('admin.withdrawals.reject', $withdrawal) }}" onsubmit="return confirm('Reject this request and return the earnings to the user?')">
                                    @csrf
                                    <button type="submit" class="rounded-lg bg-rose-900 px-3 py-2 text-xs font-bold text-white hover:bg-rose-800">Reject</button>
                                </form>
                            </div>
                        @elseif($withdrawal->reviewed_at)
                            <p class="text-xs text-slate-500">Reviewed {{ $withdrawal->reviewed_at->format('M j, Y H:i') }}</p>
                        @endif
                    </div>
                </article>
            @empty
                <p class="rounded-2xl border border-slate-800 bg-[#0b1120] p-4 text-sm text-slate-500">No withdrawal requests yet.</p>
            @endforelse
        </div>
        <div class="mt-5">{{ $withdrawals->links() }}</div>
    </section>
</div>
@endsection
