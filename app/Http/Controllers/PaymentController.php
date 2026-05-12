<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Payment;
use App\Models\Vehicle;
use App\Support\WashingBayPricing;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $payments = Payment::with(['vehicle', 'package'])->orderByDesc('payment_date')->get();
        $vehicles = Vehicle::orderBy('license_plate')->get();
        $packages = Package::orderBy('Package_name')->get();

        if ($request->expectsJson()) {
            return response()->json([
                'payments' => $payments,
                'vehicles' => $vehicles,
                'packages' => $packages,
            ]);
        }

        return view('payments.index', compact('payments', 'vehicles', 'packages'));
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'vehicle_id' => ['required', 'exists:vehicles,Vehicle_id'],
            'package_id' => ['required', 'exists:packages,Package_id'],
            'payment_date' => ['required', 'date'],
        ]);

        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);
        $package = Package::findOrFail($validated['package_id']);
        $amount = WashingBayPricing::calculate($vehicle->vehicle_size, $package->Package_name);

        $payment = Payment::create([
            'license_plate' => $vehicle->license_plate,
            'vehicle_id' => $vehicle->Vehicle_id,
            'package_id' => $package->Package_id,
            'amount' => $amount,
            'payment_date' => $validated['payment_date'],
        ]);

        $vehicle->update(['package_id' => $package->Package_id]);

        if ($request->expectsJson()) {
            return response()->json($payment->load(['vehicle', 'package']), 201);
        }

        return redirect()->route('payments.index')->with('success', 'Payment recorded successfully.');
    }

    public function edit(Payment $payment): View|JsonResponse
    {
        $vehicles = Vehicle::orderBy('license_plate')->get();
        $packages = Package::orderBy('Package_name')->get();

        if (request()->expectsJson()) {
            return response()->json([
                'payment' => $payment->load(['vehicle', 'package']),
                'vehicles' => $vehicles,
                'packages' => $packages,
            ]);
        }

        return view('payments.edit', compact('payment', 'vehicles', 'packages'));
    }

    public function update(Request $request, Payment $payment): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'vehicle_id' => ['required', 'exists:vehicles,Vehicle_id'],
            'package_id' => ['required', 'exists:packages,Package_id'],
            'payment_date' => ['required', 'date'],
        ]);

        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);
        $package = Package::findOrFail($validated['package_id']);
        $amount = WashingBayPricing::calculate($vehicle->vehicle_size, $package->Package_name);

        $payment->update([
            'license_plate' => $vehicle->license_plate,
            'vehicle_id' => $vehicle->Vehicle_id,
            'package_id' => $package->Package_id,
            'amount' => $amount,
            'payment_date' => $validated['payment_date'],
        ]);

        $vehicle->update(['package_id' => $package->Package_id]);

        if ($request->expectsJson()) {
            return response()->json($payment->fresh()->load(['vehicle', 'package']));
        }

        return redirect()->route('payments.index')->with('success', 'Payment updated successfully.');
    }

    public function destroy(Request $request, Payment $payment): RedirectResponse|JsonResponse
    {
        $payment->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Payment deleted.']);
        }

        return redirect()->route('payments.index')->with('success', 'Payment deleted successfully.');
    }
}
