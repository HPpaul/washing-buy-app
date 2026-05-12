<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Washing Bay') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans text-slate-900">
    <div class="mx-auto flex min-h-screen w-full max-w-7xl flex-col px-4 py-6 sm:px-6 lg:px-8">
        <header class="glass-panel mb-6 rounded-3xl px-6 py-4">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.25em] text-emerald-600">Washing Bay</p>
                    <h1 class="text-2xl font-bold text-slate-900">{{ $title ?? 'Management System' }}</h1>
                </div>
                <nav class="flex flex-wrap gap-2 text-sm font-medium">
                    <a href="{{ route('dashboard') }}" class="rounded-full bg-slate-900 px-4 py-2 text-white">Dashboard</a>
                    <a href="{{ route('users.index') }}" class="rounded-full bg-white px-4 py-2 text-slate-700">Users</a>
                    <a href="{{ route('packages.index') }}" class="rounded-full bg-white px-4 py-2 text-slate-700">Packages</a>
                    <a href="{{ route('vehicles.index') }}" class="rounded-full bg-white px-4 py-2 text-slate-700">Vehicles</a>
                    <a href="{{ route('payments.index') }}" class="rounded-full bg-white px-4 py-2 text-slate-700">Payments</a>
                    <a href="{{ route('reports.index') }}" class="rounded-full bg-white px-4 py-2 text-slate-700">Reports</a>
                    <a href="{{ route('react-dashboard') }}" class="rounded-full bg-white px-4 py-2 text-slate-700">React UI</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="rounded-full bg-rose-600 px-4 py-2 text-white">Logout</button>
                    </form>
                </nav>
            </div>
        </header>

        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-800">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <main class="flex-1">
            @yield('content')
        </main>
    </div>
</body>
</html>
