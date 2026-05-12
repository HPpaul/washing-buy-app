<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register | Washing Bay</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-white">
    <div class="grid min-h-screen place-items-center px-4 py-10">
        <div class="glass-panel w-full max-w-md rounded-3xl p-8 text-slate-900">
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-emerald-600">Create Account</p>
            <h1 class="mt-2 text-3xl font-bold">Register a receptionist account</h1>
            <p class="mt-2 text-sm text-slate-600">This account can sign in with sessions and use the CRUD dashboard.</p>

            <form action="{{ route('register.store') }}" method="POST" class="mt-8 space-y-4">
                @csrf
                <div>
                    <label class="mb-2 block text-sm font-medium">User Name</label>
                    <input name="UserName" value="{{ old('UserName') }}" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none ring-0 focus:border-emerald-500" required>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium">Password</label>
                    <input type="password" name="Password" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none ring-0 focus:border-emerald-500" required>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium">Confirm Password</label>
                    <input type="password" name="Password_confirmation" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none ring-0 focus:border-emerald-500" required>
                </div>
                <button class="w-full rounded-2xl bg-emerald-600 px-4 py-3 font-semibold text-white">Create Account</button>
            </form>

            <div class="mt-4 text-sm text-slate-600">
                Already have an account? <a href="{{ route('login') }}" class="font-semibold text-emerald-700">Sign in</a>
            </div>
        </div>
    </div>
</body>
</html>
