<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $vehicles = Vehicle::with('package')->orderBy('license_plate')->get();
        $packages = Package::orderBy('Package_name')->get();

        if ($request->expectsJson()) {
            return response()->json([
                'vehicles' => $vehicles,
                'packages' => $packages,
            ]);
        }

        return view('vehicles.index', compact('vehicles', 'packages'));
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'license_plate' => ['required', 'string', 'max:255', 'unique:vehicles,license_plate'],
            'vehicle_type' => ['required', 'string', 'max:255'],
            'vehicle_size' => ['required', 'string', 'in:small,medium,big,long'],
            'owner_name' => ['required', 'string', 'max:255'],
            'owner_phone' => ['required', 'string', 'max:50'],
            'package_id' => ['required', 'exists:packages,Package_id'],
        ]);

        $vehicle = Vehicle::create($validated);

        if ($request->expectsJson()) {
            return response()->json($vehicle->load('package'), 201);
        }

        return redirect()->route('vehicles.index')->with('success', 'Vehicle recorded successfully.');
    }

    public function edit(Vehicle $vehicle): View|JsonResponse
    {
        $packages = Package::orderBy('Package_name')->get();

        if (request()->expectsJson()) {
            return response()->json([
                'vehicle' => $vehicle->load('package'),
                'packages' => $packages,
            ]);
        }

        return view('vehicles.edit', compact('vehicle', 'packages'));
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'license_plate' => ['required', 'string', 'max:255', 'unique:vehicles,license_plate,' . $vehicle->Vehicle_id . ',Vehicle_id'],
            'vehicle_type' => ['required', 'string', 'max:255'],
            'vehicle_size' => ['required', 'string', 'in:small,medium,big,long'],
            'owner_name' => ['required', 'string', 'max:255'],
            'owner_phone' => ['required', 'string', 'max:50'],
            'package_id' => ['required', 'exists:packages,Package_id'],
        ]);

        $vehicle->update($validated);

        if ($request->expectsJson()) {
            return response()->json($vehicle->fresh()->load('package'));
        }

        return redirect()->route('vehicles.index')->with('success', 'Vehicle updated successfully.');
    }

    public function destroy(Request $request, Vehicle $vehicle): RedirectResponse|JsonResponse
    {
        $vehicle->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Vehicle deleted.']);
        }

        return redirect()->route('vehicles.index')->with('success', 'Vehicle deleted successfully.');
    }
}
