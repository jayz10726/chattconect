@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl">

    <h1 class="text-3xl font-extrabold tracking-tight text-white">
        Earnings &amp; withdrawals
    </h1>

    <p class="mt-2 text-sm leading-6 text-slate-400">
        Request an M-Pesa payout from your available earnings.
        Requests are reviewed manually after activation.
    </p>

    {{-- Available earnings --}}
    <div class="mt-6 rounded-2xl border border-emerald-300/20 bg-emerald-300/[0.06] p-5">

        <p class="text-sm font-semibold text-slate-300">
            Available earnings
        </p>

        <p class="mt-1 text-3xl font-extrabold text-white">
            KSh {{ number_format($earningsKobo / 100, 2) }}
        </p>

        <p class="mt-2 text-xs leading-5 text-slate-400">
            Minimum withdrawal: KSh {{ number_format($minimumKobo / 100, 2) }}.
            Earnings are reserved while a request is pending.
        </p>

    </div>

    {{-- Withdrawal form --}}
    <form method="POST"
          action="{{ route('withdrawals.store') }}"
          class="mt-5 space-y-4 rounded-2xl border border-slate-800 bg-[#0b1120] p-5">

        @csrf

        <h2 class="text-lg font-bold text-white">
            Request a withdrawal
        </h2>

        {{-- Withdrawal amount --}}
        <label class="block text-sm font-semibold text-slate-300">

            Amount (KSh)

            <input
                type="number"
                name="amount_ksh"
                min="{{ (int) ($minimumKobo / 100) }}"
                step="1"
                value="{{ old('amount_ksh') }}"
                required
                class="mt-1.5 block w-full rounded-xl border border-slate-700 bg-slate-950 px-3 py-2.5 text-white focus:border-blue-400 focus:outline-none"
            >

        </label>

        {{-- M-Pesa number --}}
        <label class="block text-sm font-semibold text-slate-300">

            M-Pesa phone number

            <input
                type="tel"
                name="payout_details"
                value="{{ old('payout_details') }}"
                placeholder="07XXXXXXXX or +2547XXXXXXXX"
                required
                autocomplete="tel"
                class="mt-1.5 block w-full rounded-xl border border-slate-700 bg-slate-950 px-3 py-2.5 text-white focus:border-blue-400 focus:outline-none"
            >

        </label>

        {{-- Withdrawal activation fee --}}
        <div class="rounded-xl border border-amber-400/20 bg-amber-400/[0.06] p-4">

            <p class="font-bold text-amber-300">
                Withdrawal activation payment
            </p>

            <p class="mt-1 text-sm text-slate-300">
                A separate KSh 300 M-Pesa payment is required
                to activate your withdrawal request.
            </p>

            <p class="mt-2 text-xs text-slate-400">
                You will receive an M-Pesa STK Push prompt.
                Enter your M-Pesa PIN to complete payment.
            </p>

            <div class="mt-3 flex items-center justify-between border-t border-amber-400/10 pt-3">

                <span class="text-sm text-slate-400">
                    Activation fee
                </span>

                <span class="text-xl font-extrabold text-amber-300">
                    KSh 300
                </span>

            </div>

        </div>

        {{-- Payment information --}}
        <div class="rounded-xl border border-slate-700 bg-slate-900/60 p-3">

            <p class="text-xs leading-5 text-slate-400">
                Your activation payment is separate from your withdrawal
                amount. Your withdrawal will only be activated after
                successful M-Pesa payment confirmation.
            </p>

        </div>

        {{-- Submit --}}
        <button
            type="submit"
            class="w-full rounded-xl bg-blue-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-blue-500"
        >
            Continue to withdrawal activation
        </button>

    </form>

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="mt-4 rounded-xl border border-red-500/20 bg-red-500/10 p-4">

            <p class="font-bold text-red-400">
                Please correct the following:
            </p>

            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-300">

                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>
    @endif

    {{-- Success message --}}
    @if (session('ok'))
        <div class="mt-4 rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm text-emerald-300">
            {{ session('ok') }}
        </div>
    @endif

    {{-- Recent withdrawal requests --}}
    <section class="mt-8">

        <h2 class="mb-3 text-lg font-bold text-white">
            Your recent requests
        </h2>

        <div class="overflow-x-auto rounded-2xl border border-slate-800 bg-[#0b1120]">

            <table class="w-full text-left text-sm text-slate-300">

                <thead class="text-xs uppercase tracking-wide text-slate-500">

                    <tr>
                        <th class="p-3">Date</th>
                        <th class="p-3">Amount</th>
                        <th class="p-3">Status</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($withdrawals as $withdrawal)

                        <tr class="border-t border-slate-800">

                            <td class="p-3 whitespace-nowrap">
                                {{ $withdrawal->created_at->format('M j, Y H:i') }}
                            </td>

                            <td class="p-3 whitespace-nowrap">
                                KSh {{ number_format($withdrawal->amount_cents / 100, 2) }}
                            </td>

                            <td class="p-3 capitalize">
                                {{ $withdrawal->status }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="p-3 text-slate-500">
                                No withdrawal requests yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

</div>
@endsection
