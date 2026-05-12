<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Payment;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $summary = $this->summaryData();

        if ($request->expectsJson()) {
            return response()->json($summary);
        }

        return view('dashboard', $summary);
    }

    public function data(): JsonResponse
    {
        return response()->json($this->summaryData());
    }

    protected function summaryData(): array
    {
        $today = now()->toDateString();
        $weekStart = now()->startOfWeek()->toDateString();
        $weekEnd = now()->endOfWeek()->toDateString();

        $dailyPayments = Payment::with(['vehicle', 'package'])
            ->whereDate('payment_date', $today)
            ->orderByDesc('payment_date')
            ->get();

        $weeklyPayments = Payment::with(['vehicle', 'package'])
            ->whereBetween('payment_date', [$weekStart, $weekEnd])
            ->orderByDesc('payment_date')
            ->get();

        $weeklyBreakdown = Payment::query()
            ->selectRaw('payment_date, COUNT(*) as payments_count, SUM(amount) as total_amount')
            ->whereBetween('payment_date', [$weekStart, $weekEnd])
            ->groupBy('payment_date')
            ->orderBy('payment_date')
            ->get();

        return [
            'users' => User::orderBy('UserName')->get(),
            'packages' => Package::orderBy('Package_name')->get(),
            'vehicles' => Vehicle::with('package')->orderBy('license_plate')->get(),
            'payments' => Payment::with(['vehicle', 'package'])->orderByDesc('payment_date')->get(),
            'summary' => [
                'users_count' => User::count(),
                'packages_count' => Package::count(),
                'vehicles_count' => Vehicle::count(),
                'payments_count' => Payment::count(),
                'today_total' => (int) Payment::whereDate('payment_date', $today)->sum('amount'),
                'week_total' => (int) Payment::whereBetween('payment_date', [$weekStart, $weekEnd])->sum('amount'),
            ],
            'daily_report' => [
                'date' => $today,
                'count' => $dailyPayments->count(),
                'total' => (int) $dailyPayments->sum('amount'),
                'payments' => $dailyPayments,
            ],
            'weekly_report' => [
                'range' => [$weekStart, $weekEnd],
                'count' => $weeklyPayments->count(),
                'total' => (int) $weeklyPayments->sum('amount'),
                'breakdown' => $weeklyBreakdown,
                'payments' => $weeklyPayments,
            ],
            'recent_payments' => Payment::with(['vehicle', 'package'])->orderByDesc('payment_date')->limit(5)->get(),
        ];
    }
}
