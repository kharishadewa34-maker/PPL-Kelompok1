<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Lease;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __invoke(Request $request): View
    {
        $dates = $request->validate([
            'start' => ['required_with:end', 'date_format:Y-m-d'],
            'end' => ['required_with:start', 'date_format:Y-m-d', 'after_or_equal:start'],
        ]);

        $start = $dates['start'] ?? now()->startOfMonth()->toDateString();
        $end = $dates['end'] ?? now()->endOfMonth()->toDateString();
        $leases = Lease::overlapping($start, $end);

        $bills = Bill::whereDate('period', '>=', Carbon::parse($start)->startOfMonth()->toDateString())
            ->whereDate('period', '<=', Carbon::parse($end)->startOfMonth()->toDateString());
        $payments = Payment::where('confirmed_at', '>=', $start)
            ->where('confirmed_at', '<', Carbon::parse($end)->addDay()->toDateString());

        return view('reports.index', [
            'start' => $start,
            'end' => $end,
            'summary' => [
                'Kamar disewa' => (clone $leases)->distinct()->count('room_id'),
                'Penghuni dengan masa sewa' => $leases->distinct()->count('tenant_id'),
                'Tagihan bulanan' => $bills->count(),
                'Pembayaran terverifikasi' => $payments->count(),
            ],
        ]);
    }
}
