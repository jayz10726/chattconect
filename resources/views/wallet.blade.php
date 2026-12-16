@extends('layouts.app')
@section('content')
@php
    $labels = [
        'ai_chat_activation_purchase' => 'AI chat account activation',
        'ai_persona_unlock_purchase' => 'Legacy AI chat unlock',
        'message_earning' => 'Chat earnings',
        'topup' => 'Legacy wallet top-up',
        'earnings_credit' => 'Earnings credit',
        'withdrawal' => 'Withdrawal request',
        'withdrawal_refund' => 'Rejected withdrawal refund',
    ];
@endphp
<h1 class="mb-2 text-3xl font-extrabold tracking-tight text-white">Payment history</h1>
<div class="mb-5 rounded-2xl border border-emerald-300/20 bg-emerald-300/[0.06] p-5">
    <p class="text-sm font-semibold text-slate-300">Available earnings</p>
    <p class="mt-1 text-3xl font-extrabold text-white">KSh {{ number_format($earningsKobo / 100, 2) }}</p>
    <p class="mt-2 text-xs leading-5 text-slate-400">Earn KSh 30 after every 6 completed chats with the same partner.</p>
</div>
<p class="mb-5 text-sm leading-6 text-slate-400">A one-time KSh account activation unlocks all chat partners after Paystack confirms payment.</p>
<div class="overflow-x-auto rounded-2xl border border-slate-800 bg-[#0b1120] p-2">
    <table class="w-full text-sm text-slate-300">
        @forelse($transactions as $transaction)
            @php $amount = $transaction->currency === 'KES' ? $transaction->amount_kobo : $transaction->amount_cents; @endphp
            <tr class="border-b border-slate-800 last:border-0">
                <td class="p-2">{{ $transaction->created_at->format('M j, H:i') }}</td>
                <td class="p-2">{{ $labels[$transaction->type] ?? 'Payment' }}</td>
                <td class="p-2 text-right font-semibold {{ $amount >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                    {{ $amount >= 0 ? '+' : '-' }}{{ $transaction->currency === 'KES' ? 'KSh ' : '$' }}{{ number_format(abs($amount) / 100, 2) }}
                </td>
            </tr>
        @empty
            <tr><td class="p-2 text-slate-500">No payments yet. Browse chats to unlock a character.</td></tr>
        @endforelse
    </table>
</div>
<a href="{{ route('inbox') }}" class="mt-5 inline-flex rounded-lg bg-blue-600 px-4 py-2 text-sm font-bold text-white transition hover:bg-blue-500">Browse chats</a>
@endsection
