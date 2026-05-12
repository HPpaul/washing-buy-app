@extends('layouts.app', ['title' => 'User Accounts'])

@section('content')
    <div class="grid gap-6 lg:grid-cols-[380px_1fr]">
        <section class="glass-panel rounded-3xl p-6">
            <h2 class="text-xl font-bold">Create User</h2>
            <form action="{{ route('users.store') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="mb-2 block text-sm font-medium">User Name</label>
                    <input name="UserName" value="{{ old('UserName') }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium">Password</label>
                    <input type="password" name="Password" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                </div>
                <button class="w-full rounded-2xl bg-slate-900 px-4 py-3 font-semibold text-white">Save User</button>
            </form>
        </section>

        <section class="glass-panel rounded-3xl p-6">
            <h2 class="text-xl font-bold">Existing Users</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-left text-slate-600">
                        <tr>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">User Name</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse($users as $user)
                            <tr>
                                <td class="px-4 py-3">{{ $user->UserId }}</td>
                                <td class="px-4 py-3">{{ $user->UserName }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-2">
                                        <a href="{{ route('users.edit', $user) }}" class="rounded-full bg-indigo-600 px-3 py-2 text-white">Edit</a>
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this user?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-full bg-rose-600 px-3 py-2 text-white">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-4 py-5 text-center text-slate-500">No users found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
