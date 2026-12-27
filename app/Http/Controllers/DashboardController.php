<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Complaint;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'title' => 'Admin',
            'summary' => [
                ['label' => 'Total Kamar', 'count' => Room::count(), 'icon' => 'bi bi-door-closed', 'theme' => 'primary'],
                ['label' => 'Kamar Tersedia', 'count' => Room::available()->count(), 'icon' => 'bi bi-door-open', 'theme' => 'success'],
                ['label' => 'Total Penghuni', 'count' => Tenant::count(), 'icon' => 'bi bi-people', 'theme' => 'info'],
                ['label' => 'Tagihan Belum Lunas', 'count' => Bill::where('status', 'belum_lunas')->count(), 'icon' => 'bi bi-receipt', 'theme' => 'warning'],
                ['label' => 'Pembayaran Menunggu Verifikasi', 'count' => Payment::whereNull('confirmed_at')->count(), 'icon' => 'bi bi-credit-card', 'theme' => 'primary'],
                ['label' => 'Keluhan Belum Selesai', 'count' => Complaint::whereIn('status', ['diajukan', 'diproses'])->count(), 'icon' => 'bi bi-chat-left-text', 'theme' => 'warning'],
            ],
        ]);
    }

    public function tenant(Request $request): View
    {
        $user = $request->user();
        $bills = Bill::ownedBy($user);

        return view('dashboard', [
            'title' => 'Penghuni',
            'summary' => [
                ['label' => 'Tagihan Belum Lunas', 'count' => (clone $bills)->where('status', 'belum_lunas')->count(), 'icon' => 'bi bi-receipt', 'theme' => 'warning'],
                ['label' => 'Pembayaran Menunggu Verifikasi', 'count' => $bills->whereHas('payment', fn (Builder $payment) => $payment->whereNull('confirmed_at'))->count(), 'icon' => 'bi bi-credit-card', 'theme' => 'primary'],
                ['label' => 'Keluhan Belum Selesai', 'count' => $user->complaints()->whereIn('status', ['diajukan', 'diproses'])->count(), 'icon' => 'bi bi-chat-left-text', 'theme' => 'warning'],
            ],
        ]);
    }
}
