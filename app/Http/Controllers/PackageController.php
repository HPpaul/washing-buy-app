<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $packages = Package::orderBy('Package_name')->get();

        if ($request->expectsJson()) {
            return response()->json($packages);
        }

        return view('packages.index', compact('packages'));
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'Package_name' => ['required', 'string', 'max:255', 'unique:packages,Package_name'],
            'fee_charged' => ['required', 'integer', 'min:1'],
        ]);

        $package = Package::create($validated);

        if ($request->expectsJson()) {
            return response()->json($package, 201);
        }

        return redirect()->route('packages.index')->with('success', 'Package saved successfully.');
    }

    public function edit(Package $package): View|JsonResponse
    {
        if (request()->expectsJson()) {
            return response()->json($package);
        }

        return view('packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'Package_name' => ['required', 'string', 'max:255', 'unique:packages,Package_name,' . $package->Package_id . ',Package_id'],
            'fee_charged' => ['required', 'integer', 'min:1'],
        ]);

        $package->update($validated);

        if ($request->expectsJson()) {
            return response()->json($package->fresh());
        }

        return redirect()->route('packages.index')->with('success', 'Package updated successfully.');
    }

    public function destroy(Request $request, Package $package): RedirectResponse|JsonResponse
    {
        $package->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Package deleted.']);
        }

        return redirect()->route('packages.index')->with('success', 'Package deleted successfully.');
    }
}
