@extends('layouts.app', ['title' => 'Edit Package'])

@section('content')
    <div class="glass-panel rounded-3xl p-6">
        <h2 class="text-xl font-bold">Update Package</h2>
        <form action="{{ route('packages.update', $package) }}" method="POST" class="mt-5 grid gap-4 md:grid-cols-2">
            @csrf
            @method('PUT')
            <div>
                <label class="mb-2 block text-sm font-medium">Package Name</label>
                <input name="Package_name" value="{{ old('Package_name', $package->Package_name) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Fee Charged</label>
                <input type="number" name="fee_charged" value="{{ old('fee_charged', $package->fee_charged) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
            </div>
            <div class="md:col-span-2 flex gap-3">
                <button class="rounded-2xl bg-emerald-600 px-4 py-3 font-semibold text-white">Update Package</button>
                <a href="{{ route('packages.index') }}" class="rounded-2xl bg-white px-4 py-3 font-semibold text-slate-700">Back</a>
            </div>
        </form>
    </div>
@endsection
