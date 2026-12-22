<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use Illuminate\View\View;

class BillController extends Controller
{
    public function index(): View
    {
        return view('bills.index', [
            'bills' => Bill::query()->with(['lease.tenant', 'lease.room'])
                ->orderByDesc('period')->orderByDesc('id')->simplePaginate(20),
        ]);
    }
}
