<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'title' => 'Admin',
            'summary' => [
                ['label' => 'Total Kamar', 'count' => Room::count(), 'icon' => 'bi bi-door-closed', 'theme' => 'primary'],
                ['label' => 'Kamar Tersedia', 'count' => Room::where('is_available', true)->count(), 'icon' => 'bi bi-door-open', 'theme' => 'success'],
                ['label' => 'Total Penghuni', 'count' => Tenant::count(), 'icon' => 'bi bi-people', 'theme' => 'info'],
                ['label' => 'Keluhan Belum Selesai', 'count' => Complaint::whereIn('status', ['diajukan', 'diproses'])->count(), 'icon' => 'bi bi-chat-left-text', 'theme' => 'warning'],
            ],
        ]);
    }
}
