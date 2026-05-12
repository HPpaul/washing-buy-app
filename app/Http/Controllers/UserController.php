<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $users = User::orderBy('UserName')->get();

        if ($request->expectsJson()) {
            return response()->json($users);
        }

        return view('users.index', compact('users'));
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'UserName' => ['required', 'string', 'max:255', 'unique:users,UserName'],
            'Password' => ['required', Password::min(8)],
        ]);

        $user = User::create([
            'UserName' => $validated['UserName'],
            'Password' => Hash::make($validated['Password']),
        ]);

        if ($request->expectsJson()) {
            return response()->json($user, 201);
        }

        return redirect()->route('users.index')->with('success', 'User account created successfully.');
    }

    public function edit(User $user): View|JsonResponse
    {
        if (request()->expectsJson()) {
            return response()->json($user);
        }

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'UserName' => ['required', 'string', 'max:255', 'unique:users,UserName,' . $user->UserId . ',UserId'],
            'Password' => ['nullable', Password::min(8)],
        ]);

        $payload = [
            'UserName' => $validated['UserName'],
        ];

        if (! empty($validated['Password'])) {
            $payload['Password'] = Hash::make($validated['Password']);
        }

        $user->update($payload);

        if ($request->expectsJson()) {
            return response()->json($user->fresh());
        }

        return redirect()->route('users.index')->with('success', 'User account updated successfully.');
    }

    public function destroy(Request $request, User $user): RedirectResponse|JsonResponse
    {
        if (auth()->check() && auth()->id() == $user->UserId) {
            return back()->withErrors(['UserName' => 'You cannot delete the account you are currently using.']);
        }

        $user->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'User deleted.']);
        }

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
