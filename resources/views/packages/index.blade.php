@extends('layouts.app', ['title' => 'Packages'])

@section('content')
    <div class="grid gap-6 lg:grid-cols-[380px_1fr]">
        <section class="glass-panel rounded-3xl p-6">
            <h2 class="text-xl font-bold">Create Package</h2>
            <form action="{{ route('packages.store') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="mb-2 block text-sm font-medium">Package Name</label>
                    <input name="Package_name" value="{{ old('Package_name') }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3" placeholder="Basic">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium">Fee Charged</label>
                    <input type="number" name="fee_charged" value="{{ old('fee_charged') }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3" placeholder="2000">
                </div>
                <button class="w-full rounded-2xl bg-emerald-600 px-4 py-3 font-semibold text-white">Save Package</button>
            </form>
        </section>

        <section class="glass-panel rounded-3xl p-6">
            <h2 class="text-xl font-bold">Existing Packages</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-left text-slate-600">
                        <tr>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Package</th>
                            <th class="px-4 py-3">Fee</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse($packages as $package)
                            <tr>
                                <td class="px-4 py-3">{{ $package->Package_id }}</td>
                                <td class="px-4 py-3">{{ $package->Package_name }}</td>
                                <td class="px-4 py-3">{{ number_format($package->fee_charged) }} RWF</td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-2">
                                        <a href="{{ route('packages.edit', $package) }}" class="rounded-full bg-indigo-600 px-3 py-2 text-white">Edit</a>
                                        <form action="{{ route('packages.destroy', $package) }}" method="POST" onsubmit="return confirm('Delete this package?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-full bg-rose-600 px-3 py-2 text-white">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-5 text-center text-slate-500">No packages found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
