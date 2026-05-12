@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <section class="grid gap-4 md:grid-cols-4">
            <div class="glass-panel rounded-3xl p-5">
                <p class="text-sm text-slate-500">Users</p>
                <p class="mt-2 text-3xl font-bold">{{ $summary['users_count'] }}</p>
            </div>
            <div class="glass-panel rounded-3xl p-5">
                <p class="text-sm text-slate-500">Vehicles</p>
                <p class="mt-2 text-3xl font-bold">{{ $summary['vehicles_count'] }}</p>
            </div>
            <div class="glass-panel rounded-3xl p-5">
                <p class="text-sm text-slate-500">Today's Revenue</p>
                <p class="mt-2 text-3xl font-bold">{{ number_format($summary['today_total']) }} RWF</p>
            </div>
            <div class="glass-panel rounded-3xl p-5">
                <p class="text-sm text-slate-500">Weekly Revenue</p>
                <p class="mt-2 text-3xl font-bold">{{ number_format($summary['week_total']) }} RWF</p>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-2">
            <div class="glass-panel rounded-3xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm uppercase tracking-[0.25em] text-emerald-600">Daily Report</p>
                        <h2 class="text-xl font-bold">{{ $daily_report['date'] }}</h2>
                    </div>
                    <p class="text-lg font-semibold">{{ number_format($daily_report['total']) }} RWF</p>
                </div>
                <p class="mt-3 text-sm text-slate-600">{{ $daily_report['count'] }} payment(s) recorded today.</p>
                <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-left text-slate-600">
                            <tr>
                                <th class="px-4 py-3">Plate</th>
                                <th class="px-4 py-3">Package</th>
                                <th class="px-4 py-3">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($daily_report['payments'] as $payment)
                                <tr>
                                    <td class="px-4 py-3">{{ $payment->license_plate }}</td>
                                    <td class="px-4 py-3">{{ $payment->package?->Package_name }}</td>
                                    <td class="px-4 py-3">{{ number_format($payment->amount) }} RWF</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="px-4 py-5 text-center text-slate-500">No payments yet today.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="glass-panel rounded-3xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm uppercase tracking-[0.25em] text-indigo-600">Weekly Report</p>
                        <h2 class="text-xl font-bold">Current week</h2>
                    </div>
                    <p class="text-lg font-semibold">{{ number_format($weekly_report['total']) }} RWF</p>
                </div>
                <p class="mt-3 text-sm text-slate-600">{{ $weekly_report['count'] }} payment(s) this week.</p>
                <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-left text-slate-600">
                            <tr>
                                <th class="px-4 py-3">Date</th>
                                <th class="px-4 py-3">Payments</th>
                                <th class="px-4 py-3">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($weekly_report['breakdown'] as $row)
                                <tr>
                                    <td class="px-4 py-3">{{ $row->payment_date }}</td>
                                    <td class="px-4 py-3">{{ $row->payments_count }}</td>
                                    <td class="px-4 py-3">{{ number_format($row->total_amount) }} RWF</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="px-4 py-5 text-center text-slate-500">No weekly payments yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-2">
            <div class="glass-panel rounded-3xl p-6">
                <h2 class="text-xl font-bold">Quick Links</h2>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <a href="{{ route('users.index') }}" class="rounded-2xl bg-slate-900 px-4 py-3 text-center font-semibold text-white">Manage Users</a>
                    <a href="{{ route('packages.index') }}" class="rounded-2xl bg-emerald-600 px-4 py-3 text-center font-semibold text-white">Manage Packages</a>
                    <a href="{{ route('vehicles.index') }}" class="rounded-2xl bg-indigo-600 px-4 py-3 text-center font-semibold text-white">Record Vehicles</a>
                    <a href="{{ route('payments.index') }}" class="rounded-2xl bg-amber-500 px-4 py-3 text-center font-semibold text-white">Record Payments</a>
                </div>
            </div>

            <div class="glass-panel rounded-3xl p-6">
                <h2 class="text-xl font-bold">Recent Payments</h2>
                <div class="mt-4 space-y-3">
                    @forelse($recent_payments as $payment)
                        <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white px-4 py-3">
                            <div>
                                <p class="font-semibold">{{ $payment->license_plate }}</p>
                                <p class="text-sm text-slate-500">{{ $payment->package?->Package_name }} | {{ $payment->payment_date }}</p>
                            </div>
                            <p class="font-bold">{{ number_format($payment->amount) }} RWF</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No payments recorded yet.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
@endsection
