@extends('layouts.app', ['title' => 'Edit Payment'])

@section('content')
    <div class="glass-panel rounded-3xl p-6">
        <h2 class="text-xl font-bold">Update Payment</h2>
        <form action="{{ route('payments.update', $payment) }}" method="POST" class="mt-5 grid gap-4 md:grid-cols-2">
            @csrf
            @method('PUT')
            <div>
                <label class="mb-2 block text-sm font-medium">Vehicle</label>
                <select name="vehicle_id" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                    @foreach($vehicles as $vehicle)
                        <option value="{{ $vehicle->Vehicle_id }}" @selected(old('vehicle_id', $payment->vehicle_id) == $vehicle->Vehicle_id)>
                            {{ $vehicle->license_plate }} - {{ $vehicle->vehicle_size }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Package</label>
                <select name="package_id" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                    @foreach($packages as $package)
                        <option value="{{ $package->Package_id }}" @selected(old('package_id', $payment->package_id) == $package->Package_id)>
                            {{ $package->Package_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Payment Date</label>
                <input type="date" name="payment_date" value="{{ old('payment_date', $payment->payment_date?->format('Y-m-d') ?? $payment->payment_date) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
            </div>
            <div class="md:col-span-2 flex gap-3">
                <button class="rounded-2xl bg-amber-500 px-4 py-3 font-semibold text-white">Update Payment</button>
                <a href="{{ route('payments.index') }}" class="rounded-2xl bg-white px-4 py-3 font-semibold text-slate-700">Back</a>
            </div>
        </form>
    </div>
@endsection
