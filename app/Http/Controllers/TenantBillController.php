<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TenantBillController extends Controller
{
    public function show(Request $request, Bill $bill): View
    {
        $bill = Bill::ownedBy($request->user())->with(['lease.room', 'payment'])->findOrFail($bill->id);

        return view('bills.show', compact('bill'));
    }

    public function index(Request $request): View
    {
        return view('bills.mine', [
            'bills' => Bill::query()->ownedBy($request->user())->with(['lease.room', 'payment'])
                ->orderByDesc('period')->orderByDesc('id')->simplePaginate(20),
        ]);
    }
}
