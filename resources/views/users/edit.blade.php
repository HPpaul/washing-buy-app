@extends('layouts.app', ['title' => 'Edit User'])

@section('content')
    <div class="glass-panel rounded-3xl p-6">
        <h2 class="text-xl font-bold">Update User</h2>
        <form action="{{ route('users.update', $user) }}" method="POST" class="mt-5 grid gap-4 md:grid-cols-2">
            @csrf
            @method('PUT')
            <div>
                <label class="mb-2 block text-sm font-medium">User Name</label>
                <input name="UserName" value="{{ old('UserName', $user->UserName) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">New Password</label>
                <input type="password" name="Password" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
            </div>
            <div class="md:col-span-2 flex gap-3">
                <button class="rounded-2xl bg-slate-900 px-4 py-3 font-semibold text-white">Update User</button>
                <a href="{{ route('users.index') }}" class="rounded-2xl bg-white px-4 py-3 font-semibold text-slate-700">Back</a>
            </div>
        </form>
    </div>
@endsection
