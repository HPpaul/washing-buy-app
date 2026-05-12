<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $today = now()->toDateString();
        $weekStart = now()->startOfWeek()->toDateString();
        $weekEnd = now()->endOfWeek()->toDateString();

        $daily = Payment::with(['vehicle', 'package'])
            ->whereDate('payment_date', $today)
            ->orderByDesc('payment_date')
            ->get();

        $weekly = Payment::with(['vehicle', 'package'])
            ->whereBetween('payment_date', [$weekStart, $weekEnd])
            ->orderByDesc('payment_date')
            ->get();

        $breakdown = Payment::query()
            ->selectRaw('payment_date, COUNT(*) as payments_count, SUM(amount) as total_amount')
            ->whereBetween('payment_date', [$weekStart, $weekEnd])
            ->groupBy('payment_date')
            ->orderBy('payment_date')
            ->get();

        $payload = [
            'daily' => $daily,
            'weekly' => $weekly,
            'breakdown' => $breakdown,
            'daily_total' => (int) $daily->sum('amount'),
            'weekly_total' => (int) $weekly->sum('amount'),
        ];

        if ($request->expectsJson()) {
            return response()->json($payload);
        }

        return view('reports.index', $payload);
    }
}
