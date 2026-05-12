<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login | Washing Bay</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-white">
    <div class="grid min-h-screen place-items-center px-4 py-10">
        <div class="glass-panel w-full max-w-md rounded-3xl p-8 text-slate-900">
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-emerald-600">Reception Login</p>
            <h1 class="mt-2 text-3xl font-bold">Sign in to the washing bay system</h1>
            <p class="mt-2 text-sm text-slate-600">Use your receptionist account to record vehicles, payments, and reports.</p>

            <form action="{{ route('login.store') }}" method="POST" class="mt-8 space-y-4">
                @csrf
                <div>
                    <label class="mb-2 block text-sm font-medium">User Name</label>
                    <input name="UserName" value="{{ old('UserName') }}" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none ring-0 focus:border-emerald-500" required>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium">Password</label>
                    <input type="password" name="Password" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none ring-0 focus:border-emerald-500" required>
                </div>
                <button class="w-full rounded-2xl bg-slate-900 px-4 py-3 font-semibold text-white">Login</button>
            </form>

            <div class="mt-4 text-sm text-slate-600">
                New account? <a href="{{ route('register') }}" class="font-semibold text-emerald-700">Create one here</a>
            </div>
        </div>
    </div>
</body>
</html>
