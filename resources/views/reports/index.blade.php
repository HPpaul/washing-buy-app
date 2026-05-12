@extends('layouts.app', ['title' => 'Reports'])

@section('content')
    <div class="space-y-6">
        <section class="grid gap-4 md:grid-cols-2">
            <div class="glass-panel rounded-3xl p-6">
                <p class="text-sm uppercase tracking-[0.25em] text-emerald-600">Daily Total</p>
                <h2 class="mt-2 text-3xl font-bold">{{ number_format($daily_total) }} RWF</h2>
                <p class="mt-2 text-sm text-slate-600">{{ $daily->count() }} payment(s) today.</p>
            </div>
            <div class="glass-panel rounded-3xl p-6">
                <p class="text-sm uppercase tracking-[0.25em] text-indigo-600">Weekly Total</p>
                <h2 class="mt-2 text-3xl font-bold">{{ number_format($weekly_total) }} RWF</h2>
                <p class="mt-2 text-sm text-slate-600">{{ $weekly->count() }} payment(s) this week.</p>
            </div>
        </section>

        <section class="glass-panel rounded-3xl p-6">
            <h2 class="text-xl font-bold">Weekly Breakdown</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-left text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Payments</th>
                            <th class="px-4 py-3">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse($breakdown as $row)
                            <tr>
                                <td class="px-4 py-3">{{ $row->payment_date }}</td>
                                <td class="px-4 py-3">{{ $row->payments_count }}</td>
                                <td class="px-4 py-3">{{ number_format($row->total_amount) }} RWF</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-4 py-5 text-center text-slate-500">No breakdown available.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-2">
            <div class="glass-panel rounded-3xl p-6">
                <h2 class="text-xl font-bold">Daily Payments</h2>
                <div class="mt-4 space-y-3">
                    @forelse($daily as $payment)
                        <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white px-4 py-3">
                            <div>
                                <p class="font-semibold">{{ $payment->license_plate }}</p>
                                <p class="text-sm text-slate-500">{{ $payment->package?->Package_name }}</p>
                            </div>
                            <p class="font-bold">{{ number_format($payment->amount) }} RWF</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No daily payments yet.</p>
                    @endforelse
                </div>
            </div>
            <div class="glass-panel rounded-3xl p-6">
                <h2 class="text-xl font-bold">Weekly Payments</h2>
                <div class="mt-4 space-y-3">
                    @forelse($weekly as $payment)
                        <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white px-4 py-3">
                            <div>
                                <p class="font-semibold">{{ $payment->license_plate }}</p>
                                <p class="text-sm text-slate-500">{{ $payment->payment_date }} | {{ $payment->package?->Package_name }}</p>
                            </div>
                            <p class="font-bold">{{ number_format($payment->amount) }} RWF</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No weekly payments yet.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
@endsection
