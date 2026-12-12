@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-6xl">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-amber-300">Super Admin</p>
            <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-white">Activity dashboard</h1>
            <p class="mt-2 text-sm text-slate-400">Monitor account access, app activity, and withdrawal requests.</p>
        </div>
        <a href="{{ route('admin.withdrawals.index') }}" class="rounded-xl bg-amber-300 px-4 py-2.5 text-sm font-bold text-slate-950 transition hover:bg-amber-200">Manage withdrawals</a>
    </div>

    <section class="mt-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="Activity summary">
        @foreach([
            ['Registered users', $userCount],
            ['Successful logins', $loginCount],
            ['Recorded activities', $activityCount],
            ['Pending withdrawals', $pendingWithdrawalCount],
        ] as [$label, $count])
            <div class="rounded-2xl border border-slate-800 bg-[#0b1120] p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</p>
                <p class="mt-2 text-2xl font-extrabold text-white">{{ number_format($count) }}</p>
            </div>
        @endforeach
    </section>

    <section class="mt-8">
        <h2 class="mb-3 text-lg font-bold text-white">Recent withdrawal activity</h2>
        <div class="overflow-x-auto rounded-2xl border border-slate-800 bg-[#0b1120]">
            <table class="w-full min-w-[640px] text-left text-sm text-slate-300">
                <thead class="text-xs uppercase tracking-wide text-slate-500">
                    <tr><th class="p-3">User</th><th class="p-3">Amount</th><th class="p-3">M-Pesa number</th><th class="p-3">Status</th><th class="p-3">Submitted</th></tr>
                </thead>
                <tbody>
                    @forelse($withdrawals as $withdrawal)
                        <tr class="border-t border-slate-800">
                            <td class="p-3">{{ $withdrawal->user->name }}<span class="block text-xs text-slate-500">{{ $withdrawal->user->email }}</span></td>
                            <td class="p-3">KSh {{ number_format($withdrawal->amount_cents / 100, 2) }}</td>
                            <td class="p-3">{{ $withdrawal->payout_details }}</td>
                            <td class="p-3 capitalize">{{ $withdrawal->status }}</td>
                            <td class="p-3">{{ $withdrawal->created_at->format('M j, Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-3 text-slate-500">No withdrawal requests yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-8">
        <h2 class="mb-3 text-lg font-bold text-white">Recent account activity</h2>
        <div class="overflow-x-auto rounded-2xl border border-slate-800 bg-[#0b1120]">
            <table class="w-full min-w-[720px] text-left text-sm text-slate-300">
                <thead class="text-xs uppercase tracking-wide text-slate-500">
                    <tr><th class="p-3">Time</th><th class="p-3">Account</th><th class="p-3">Activity</th><th class="p-3">IP address</th><th class="p-3">Result</th></tr>
                </thead>
                <tbody>
                    @forelse($activities as $activity)
                        <tr class="border-t border-slate-800">
                            <td class="p-3 whitespace-nowrap">{{ $activity->created_at->format('M j, Y H:i:s') }}</td>
                            <td class="p-3">{{ $activity->user?->name ?? 'Deleted account' }}<span class="block text-xs text-slate-500">{{ $activity->user?->email }}</span></td>
                            <td class="p-3">{{ ucwords(str_replace(['.', '_'], ' ', $activity->action)) }}</td>
                            <td class="p-3">{{ $activity->ip_address ?? 'Unavailable' }}</td>
                            <td class="p-3">{{ $activity->meta['status_code'] ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-3 text-slate-500">No activity recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $activities->links() }}</div>
    </section>
</div>
@endsection
