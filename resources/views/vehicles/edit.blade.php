@extends('layouts.app', ['title' => 'Edit Vehicle'])

@section('content')
    <div class="glass-panel rounded-3xl p-6">
        <h2 class="text-xl font-bold">Update Vehicle</h2>
        <form action="{{ route('vehicles.update', $vehicle) }}" method="POST" class="mt-5 grid gap-4 md:grid-cols-2">
            @csrf
            @method('PUT')
            <div>
                <label class="mb-2 block text-sm font-medium">License Plate</label>
                <input name="license_plate" value="{{ old('license_plate', $vehicle->license_plate) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Vehicle Type</label>
                <input name="vehicle_type" value="{{ old('vehicle_type', $vehicle->vehicle_type) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Vehicle Size</label>
                <select name="vehicle_size" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                    @foreach(['small', 'medium', 'big', 'long'] as $size)
                        <option value="{{ $size }}" @selected(old('vehicle_size', $vehicle->vehicle_size) === $size)>{{ ucfirst($size) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Owner Name</label>
                <input name="owner_name" value="{{ old('owner_name', $vehicle->owner_name) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Owner Phone</label>
                <input name="owner_phone" value="{{ old('owner_phone', $vehicle->owner_phone) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Package</label>
                <select name="package_id" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                    @foreach($packages as $package)
                        <option value="{{ $package->Package_id }}" @selected(old('package_id', $vehicle->package_id) == $package->Package_id)>{{ $package->Package_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2 flex gap-3">
                <button class="rounded-2xl bg-indigo-600 px-4 py-3 font-semibold text-white">Update Vehicle</button>
                <a href="{{ route('vehicles.index') }}" class="rounded-2xl bg-white px-4 py-3 font-semibold text-slate-700">Back</a>
            </div>
        </form>
    </div>
@endsection
