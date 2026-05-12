@extends('layouts.app', ['title' => 'Vehicles'])

@section('content')
    <div class="grid gap-6 lg:grid-cols-[420px_1fr]">
        <section class="glass-panel rounded-3xl p-6">
            <h2 class="text-xl font-bold">Record Vehicle</h2>
            <form action="{{ route('vehicles.store') }}" method="POST" class="mt-5 grid gap-4">
                @csrf
                <div>
                    <label class="mb-2 block text-sm font-medium">License Plate</label>
                    <input name="license_plate" value="{{ old('license_plate') }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium">Vehicle Type</label>
                    <input name="vehicle_type" value="{{ old('vehicle_type') }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3" placeholder="SUV / Sedan / Truck">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium">Vehicle Size</label>
                    <select name="vehicle_size" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                        <option value="">Choose size</option>
                        <option value="small">Small</option>
                        <option value="medium">Medium</option>
                        <option value="big">Big</option>
                        <option value="long">Long</option>
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium">Owner Name</label>
                    <input name="owner_name" value="{{ old('owner_name') }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium">Owner Phone</label>
                    <input name="owner_phone" value="{{ old('owner_phone') }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium">Package</label>
                    <select name="package_id" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                        <option value="">Choose package</option>
                        @foreach($packages as $package)
                            <option value="{{ $package->Package_id }}">{{ $package->Package_name }} - {{ number_format($package->fee_charged) }} RWF</option>
                        @endforeach
                    </select>
                </div>
                <button class="w-full rounded-2xl bg-indigo-600 px-4 py-3 font-semibold text-white">Save Vehicle</button>
            </form>
        </section>

        <section class="glass-panel rounded-3xl p-6">
            <h2 class="text-xl font-bold">Recorded Vehicles</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-left text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Plate</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Size</th>
                            <th class="px-4 py-3">Owner</th>
                            <th class="px-4 py-3">Package</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse($vehicles as $vehicle)
                            <tr>
                                <td class="px-4 py-3">{{ $vehicle->license_plate }}</td>
                                <td class="px-4 py-3">{{ $vehicle->vehicle_type }}</td>
                                <td class="px-4 py-3">{{ $vehicle->vehicle_size }}</td>
                                <td class="px-4 py-3">{{ $vehicle->owner_name }}<br><span class="text-slate-500">{{ $vehicle->owner_phone }}</span></td>
                                <td class="px-4 py-3">{{ $vehicle->package?->Package_name }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-2">
                                        <a href="{{ route('vehicles.edit', $vehicle) }}" class="rounded-full bg-indigo-600 px-3 py-2 text-white">Edit</a>
                                        <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" onsubmit="return confirm('Delete this vehicle?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-full bg-rose-600 px-3 py-2 text-white">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-5 text-center text-slate-500">No vehicles found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
