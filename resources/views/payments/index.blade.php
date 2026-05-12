@extends('layouts.app', ['title' => 'Payments'])

@section('content')
    <div class="grid gap-6 lg:grid-cols-[420px_1fr]">
        <section class="glass-panel rounded-3xl p-6">
            <h2 class="text-xl font-bold">Record Payment</h2>
            <p class="mt-2 text-sm text-slate-600">Amount is calculated automatically from vehicle size and package.</p>
            <form action="{{ route('payments.store') }}" method="POST" class="mt-5 grid gap-4">
                @csrf
                <div>
                    <label class="mb-2 block text-sm font-medium">Vehicle</label>
                    <select name="vehicle_id" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                        <option value="">Choose vehicle</option>
                        @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->Vehicle_id }}">{{ $vehicle->license_plate }} - {{ $vehicle->vehicle_size }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium">Package</label>
                    <select name="package_id" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                        <option value="">Choose package</option>
                        @foreach($packages as $package)
                            <option value="{{ $package->Package_id }}">{{ $package->Package_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium">Payment Date</label>
                    <input type="date" name="payment_date" value="{{ old('payment_date', now()->toDateString()) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                </div>
                <button class="w-full rounded-2xl bg-amber-500 px-4 py-3 font-semibold text-white">Save Payment</button>
            </form>
        </section>

        <section class="glass-panel rounded-3xl p-6">
            <h2 class="text-xl font-bold">Recorded Payments</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-left text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Plate</th>
                            <th class="px-4 py-3">Vehicle</th>
                            <th class="px-4 py-3">Package</th>
                            <th class="px-4 py-3">Amount</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse($payments as $payment)
                            <tr>
                                <td class="px-4 py-3">{{ $payment->payment_date }}</td>
                                <td class="px-4 py-3">{{ $payment->license_plate }}</td>
                                <td class="px-4 py-3">{{ $payment->vehicle?->vehicle_size }}</td>
                                <td class="px-4 py-3">{{ $payment->package?->Package_name }}</td>
                                <td class="px-4 py-3">{{ number_format($payment->amount) }} RWF</td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-2">
                                        <a href="{{ route('payments.edit', $payment) }}" class="rounded-full bg-indigo-600 px-3 py-2 text-white">Edit</a>
                                        <form action="{{ route('payments.destroy', $payment) }}" method="POST" onsubmit="return confirm('Delete this payment?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-full bg-rose-600 px-3 py-2 text-white">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-5 text-center text-slate-500">No payments found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
